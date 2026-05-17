<?php
namespace App\Controllers;

class Invoice extends BaseController
{
    public function show($id)
    {
        $db = \Config\Database::connect();
        $order = $db->table('orders o')
            ->select('o.*, c.CustomerName, c.ContactName, c.Address, c.City, c.PostalCode, c.Country, s.ShipperName, e.FirstName, e.LastName')
            ->join('customers c', 'c.CustomerID = o.CustomerID', 'left')
            ->join('shippers  s', 's.ShipperID = o.ShipperID',   'left')
            ->join('employees e', 'e.EmployeeID = o.EmployeeID', 'left')
            ->where('o.OrderID', $id)
            ->get(1)->getRowArray();
        if (!$order) return redirect()->to('/orders')->with('error', 'Pedido no existe.');

        // Si es cliente, solo puede ver SU factura
        $user = session()->get('user');
        if ($user['role'] === 'cliente' && (int)$order['CustomerID'] !== (int)($user['customer_id'] ?? 0)) {
            return redirect()->to('/mis-pedidos')->with('error', 'No autorizado.');
        }

        // Si aún no está facturado, info
        $items = $db->table('order_details od')
            ->select('od.Quantity, p.ProductName, p.Price, p.Unit, c.CategoryName')
            ->join('products p', 'p.ProductID = od.ProductID')
            ->join('categories c', 'c.CategoryID = p.CategoryID', 'left')
            ->where('od.OrderID', $id)
            ->get()->getResultArray();

        return view('invoice/show', compact('order','items'));
    }
}
