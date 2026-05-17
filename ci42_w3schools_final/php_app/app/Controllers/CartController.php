<?php
namespace App\Controllers;

use App\Libraries\Cart;

class CartController extends BaseController
{
    public function index()
    {
        $data = Cart::detailed();
        return view('layout/header', ['titulo' => 'Tu carrito'])
             . view('cart/index', $data)
             . view('layout/footer');
    }

    public function add($id)
    {
        $qty = max(1, (int) $this->request->getPost('qty', FILTER_DEFAULT) ?: 1);
        $product = \Config\Database::connect()->table('products')->where('ProductID', $id)->get(1)->getRow();
        if (!$product) return redirect()->to('/catalogo')->with('error', 'Producto no encontrado.');
        if ($product->Stock <= 0) return redirect()->back()->with('error', 'Producto sin stock.');

        $current = Cart::items()[$id] ?? 0;
        if ($current + $qty > $product->Stock) {
            return redirect()->back()->with('error', "Stock insuficiente. Disponibles: {$product->Stock}");
        }
        Cart::add((int)$id, $qty);
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['ok' => true, 'count' => Cart::count()]);
        }
        return redirect()->to('/carrito')->with('mensaje', 'Producto agregado al carrito.');
    }

    public function update($id)
    {
        $qty = (int) $this->request->getPost('qty');
        Cart::set((int)$id, $qty);
        return redirect()->to('/carrito');
    }

    public function remove($id)
    {
        Cart::remove((int)$id);
        return redirect()->to('/carrito')->with('mensaje', 'Producto eliminado.');
    }

    public function clear()
    {
        Cart::clear();
        return redirect()->to('/carrito')->with('mensaje', 'Carrito vaciado.');
    }

    public function checkout()
    {
        $user = session()->get('user');
        if (empty($user['customer_id'])) {
            return redirect()->to('/perfil')->with('error',
                'Tu usuario aún no está vinculado a un cliente. Pide al administrador que te vincule antes de hacer pedidos.');
        }
        $data = Cart::detailed();
        if (empty($data['rows'])) return redirect()->to('/catalogo')->with('error', 'Tu carrito está vacío.');

        $shippers = \Config\Database::connect()->table('shippers')->get()->getResultArray();
        return view('layout/header', ['titulo' => 'Confirmar pedido'])
             . view('cart/checkout', array_merge($data, ['shippers' => $shippers]))
             . view('layout/footer');
    }

    public function place()
    {
        $user = session()->get('user');
        if (empty($user['customer_id'])) {
            return redirect()->to('/perfil')->with('error',
                'No puedes confirmar el pedido: tu usuario no está vinculado a un cliente. Solicita al administrador la vinculación.');
        }
        $customerId = (int) $user['customer_id'];
        $shipperId = (int) $this->request->getPost('shipper_id') ?: 1;
        $note = trim((string) $this->request->getPost('note'));

        $data = Cart::detailed();
        if (empty($data['rows'])) return redirect()->to('/catalogo')->with('error', 'Carrito vacío.');

        $db = \Config\Database::connect();
        $db->transStart();

        // Validar stock disponible
        foreach ($data['rows'] as $r) {
            if ($r['qty'] > $r['Stock']) {
                $db->transRollback();
                return redirect()->to('/carrito')->with('error', "Stock insuficiente para {$r['ProductName']}. Disponibles: {$r['Stock']}.");
            }
        }

        // Crear pedido en estado "nuevo" SIN empleado asignado (un empleado lo tomará)
        $db->table('orders')->insert([
            'CustomerID' => $customerId,
            'EmployeeID' => null,
            'OrderDate'  => date('Y-m-d'),
            'ShipperID'  => $shipperId,
            'Status'     => 'nuevo',
            'Total'      => $data['total'],
            'CreatedByUserID' => (int) $user['id'],
            'Note'       => $note ?: null,
        ]);
        $orderId = (int) $db->insertID();

        // Insertar detalles + DESCONTAR STOCK
        foreach ($data['rows'] as $r) {
            $db->table('order_details')->insert([
                'OrderID'   => $orderId,
                'ProductID' => $r['ProductID'],
                'Quantity'  => $r['qty'],
            ]);
            $newStock = $r['Stock'] - $r['qty'];
            $db->table('products')->where('ProductID', $r['ProductID'])->update(['Stock' => $newStock]);
            $db->table('stock_movements')->insert([
                'ProductID'    => $r['ProductID'],
                'movement_type'=> 'venta',
                'quantity'     => -$r['qty'],
                'stock_before' => $r['Stock'],
                'stock_after'  => $newStock,
                'reference'    => "Order #$orderId",
                'user_id'      => (int) $user['id'],
                'username'     => $user['username'],
                'note'         => 'Reserva por pedido nuevo',
            ]);
        }

        $db->table('order_logs')->insert([
            'OrderID'     => $orderId,
            'status_from' => null,
            'status_to'   => 'nuevo',
            'user_id'     => (int) $user['id'],
            'username'    => $user['username'],
            'note'        => 'Pedido creado desde el carrito. Pendiente de que un empleado lo tome.',
        ]);

        $db->transComplete();

        Cart::clear();
        return redirect()->to('/mis-pedidos')->with('mensaje', "Pedido #$orderId creado. Estado: NUEVO. Un empleado lo tomará pronto.");
    }
}
