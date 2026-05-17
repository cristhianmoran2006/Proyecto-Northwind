<?php
namespace App\Controllers;

class MyOrders extends BaseController
{
    public function index()
    {
        $user = session()->get('user');
        $customerId = $user['customer_id'] ?? 1;
        $db = \Config\Database::connect();
        $rows = $db->table('orders o')
            ->select('o.*, s.ShipperName')
            ->join('shippers s', 's.ShipperID = o.ShipperID', 'left')
            ->where('o.CustomerID', $customerId)
            ->orderBy('o.OrderID', 'DESC')
            ->get()->getResultArray();
        return view('layout/header', ['titulo' => 'Mis pedidos'])
             . view('myorders/index', ['orders' => $rows])
             . view('layout/footer');
    }

    public function show($id)
    {
        $user = session()->get('user');
        $customerId = $user['customer_id'] ?? 1;
        $db = \Config\Database::connect();
        $order = $db->table('orders o')
            ->select('o.*, s.ShipperName, c.CustomerName, c.City, c.Country')
            ->join('shippers s', 's.ShipperID = o.ShipperID', 'left')
            ->join('customers c', 'c.CustomerID = o.CustomerID', 'left')
            ->where('o.OrderID', $id)
            ->where('o.CustomerID', $customerId)
            ->get(1)->getRowArray();
        if (!$order) return redirect()->to('/mis-pedidos')->with('error', 'Pedido no encontrado.');

        $items = $db->table('order_details od')
            ->select('od.Quantity, p.ProductName, p.Price, p.Unit, p.ImageURL, c.CategoryName')
            ->join('products p', 'p.ProductID = od.ProductID')
            ->join('categories c', 'c.CategoryID = p.CategoryID', 'left')
            ->where('od.OrderID', $id)
            ->get()->getResultArray();

        $logs = $db->table('order_logs')->where('OrderID', $id)->orderBy('id', 'DESC')->get()->getResultArray();

        return view('layout/header', ['titulo' => "Pedido #$id"])
             . view('myorders/detail', ['order' => $order, 'items' => $items, 'logs' => $logs])
             . view('layout/footer');
    }
}
