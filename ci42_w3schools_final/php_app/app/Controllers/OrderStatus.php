<?php
namespace App\Controllers;

/**
 * Workflow: nuevo → facturado → enviado → entregado (+ cancelado)
 * Sistema "tomar pedido": un pedido NUEVO sin empleado, el primer empleado que lo toma queda asignado.
 * Otros empleados no pueden tocarlo (solo ver). Admin puede reasignar con razón.
 */
class OrderStatus extends BaseController
{
    public const FLOW = [
        'nuevo'      => ['facturado', 'cancelado'],
        'facturado'  => ['enviado',   'cancelado'],
        'enviado'    => ['entregado', 'cancelado'],
        'entregado'  => [],
        'cancelado'  => [],
    ];

    public const LABELS = [
        'nuevo'      => 'Nuevo', 'facturado' => 'Facturado', 'enviado' => 'Enviado',
        'entregado'  => 'Entregado', 'cancelado' => 'Cancelado',
    ];

    /** Empleado toma un pedido nuevo sin asignar */
    public function take($id)
    {
        $user = session()->get('user');
        if ($user['role'] !== 'empleado' || empty($user['employee_id'])) {
            return redirect()->back()->with('error', 'Solo empleados pueden tomar pedidos.');
        }
        $db = \Config\Database::connect();
        $order = $db->table('orders')->where('OrderID', $id)->get(1)->getRowArray();
        if (!$order) return redirect()->to('/orders')->with('error', 'Pedido no existe.');
        if (!empty($order['EmployeeID'])) {
            return redirect()->to('/orders')->with('error', 'Este pedido ya fue tomado por otro empleado.');
        }
        $db->table('orders')->where('OrderID', $id)->update(['EmployeeID' => (int) $user['employee_id']]);
        $db->table('order_logs')->insert([
            'OrderID' => $id, 'status_from' => 'nuevo', 'status_to' => 'nuevo',
            'user_id' => (int) $user['id'], 'username' => $user['username'],
            'note' => 'Pedido tomado por el empleado.',
        ]);
        return redirect()->to('/orders')->with('mensaje', "Has tomado el pedido #$id. Ahora es tuyo.");
    }

    /** Admin reasigna pedido a otro empleado (con razón obligatoria) */
    public function reassign($id)
    {
        $user = session()->get('user');
        if ($user['role'] !== 'admin') return redirect()->to('/dashboard');
        $newEmp = (int) $this->request->getPost('employee_id');
        $reason = trim((string) $this->request->getPost('reason'));
        if ($newEmp <= 0 || $reason === '') {
            return redirect()->back()->with('error', 'Debes elegir empleado y dar una razón.');
        }
        $db = \Config\Database::connect();
        $order = $db->table('orders')->where('OrderID', $id)->get(1)->getRowArray();
        if (!$order) return redirect()->back()->with('error', 'Pedido no existe.');
        $oldEmp = $order['EmployeeID'];
        $db->table('orders')->where('OrderID', $id)->update(['EmployeeID' => $newEmp]);
        $db->table('admin_actions')->insert([
            'entity_type' => 'order', 'entity_id' => (int) $id, 'action' => 'update',
            'reason' => $reason,
            'changes' => json_encode(['EmployeeID' => ['from' => $oldEmp, 'to' => $newEmp]]),
            'user_id' => (int) $user['id'], 'username' => $user['username'],
        ]);
        return redirect()->to('/orders')->with('mensaje', "Pedido #$id reasignado al empleado #$newEmp.");
    }

    public function transition($id, $to)
    {
        $user = session()->get('user');
        $role = $user['role'] ?? '';

        if ($role === 'cliente') {
            return redirect()->back()->with('error', 'No tienes permiso para cambiar el estado del pedido.');
        }

        $db = \Config\Database::connect();
        $order = $db->table('orders')->where('OrderID', $id)->get(1)->getRowArray();
        if (!$order) return redirect()->to('/orders')->with('error', 'Pedido no existe.');

        // Empleado solo puede tocar SU pedido
        if ($role === 'empleado') {
            if (empty($order['EmployeeID'])) {
                return redirect()->back()->with('error', 'Primero debes TOMAR este pedido.');
            }
            if ((int) $order['EmployeeID'] !== (int) ($user['employee_id'] ?? 0)) {
                return redirect()->back()->with('error', 'Este pedido pertenece a otro empleado.');
            }
        }

        $from = $order['Status'];
        if (!in_array($to, self::FLOW[$from] ?? [], true)) {
            return redirect()->back()->with('error', "Transición inválida: $from → $to");
        }

        $note      = trim((string) $this->request->getPost('note'));
        $shipperId = (int) $this->request->getPost('shipper_id');

        $db->transStart();

        $updates = ['Status' => $to];

        if ($to === 'facturado') {
            $updates['InvoiceNumber'] = 'INV-' . date('Ymd') . '-' . str_pad($id, 5, '0', STR_PAD_LEFT);
            $updates['InvoiceDate']   = date('Y-m-d');
        }

        if ($to === 'enviado' && $shipperId > 0) {
            $updates['ShipperID'] = $shipperId;
        }

        if ($to === 'cancelado' && in_array($from, ['nuevo','facturado','enviado'], true)) {
            $details = $db->table('order_details od')
                ->select('od.ProductID, od.Quantity, p.ProductName, p.Stock')
                ->join('products p', 'p.ProductID = od.ProductID')
                ->where('od.OrderID', $id)->get()->getResultArray();
            foreach ($details as $d) {
                $newStock = $d['Stock'] + $d['Quantity'];
                $db->table('products')->where('ProductID', $d['ProductID'])->update(['Stock' => $newStock]);
                $db->table('stock_movements')->insert([
                    'ProductID' => $d['ProductID'], 'movement_type' => 'cancelacion',
                    'quantity' => $d['Quantity'], 'stock_before' => $d['Stock'], 'stock_after' => $newStock,
                    'reference' => "Order #$id", 'user_id' => (int) $user['id'],
                    'username' => $user['username'], 'note' => 'Devolución por cancelación',
                ]);
            }
        }

        $db->table('orders')->where('OrderID', $id)->update($updates);

        $db->table('order_logs')->insert([
            'OrderID' => $id, 'status_from' => $from, 'status_to' => $to,
            'user_id' => (int) $user['id'], 'username' => $user['username'],
            'note' => $note ?: null,
        ]);

        $db->transComplete();
        return redirect()->back()->with('mensaje', "Pedido #$id ahora está: " . (self::LABELS[$to] ?? $to));
    }
}
