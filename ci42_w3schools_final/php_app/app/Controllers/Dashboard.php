<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\SupplierModel;
use App\Models\CustomerModel;
use App\Models\EmployeeModel;
use App\Models\OrderModel;
use App\Models\ShipperModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $stats = [
            'productos'  => (new ProductModel())->countAll(),
            'categorias' => (new CategoryModel())->countAll(),
            'proveedores'=> (new SupplierModel())->countAll(),
            'clientes'   => (new CustomerModel())->countAll(),
            'empleados'  => (new EmployeeModel())->countAll(),
            'envios'     => (new ShipperModel())->countAll(),
            'ordenes'    => (new OrderModel())->countAll(),
            'usuarios'   => (new UserModel())->countAll(),
        ];

        // Ingreso total estimado
        $row = $db->query("
            SELECT COALESCE(SUM(p.Price * od.Quantity), 0) AS total
            FROM order_details od
            INNER JOIN products p ON p.ProductID = od.ProductID
        ")->getRow();
        $stats['ingresos'] = (float) ($row->total ?? 0);

        // Top 5 productos más vendidos
        $top = $db->query("
            SELECT p.ProductName, SUM(od.Quantity) AS vendidos
            FROM order_details od
            INNER JOIN products p ON p.ProductID = od.ProductID
            GROUP BY p.ProductID, p.ProductName
            ORDER BY vendidos DESC
            LIMIT 5
        ")->getResultArray();

        // Productos por categoría
        $porCat = $db->query("
            SELECT c.CategoryName, COUNT(p.ProductID) AS total
            FROM categories c
            LEFT JOIN products p ON p.CategoryID = c.CategoryID
            GROUP BY c.CategoryID, c.CategoryName
            ORDER BY total DESC
        ")->getResultArray();

        // Últimas órdenes
        $ultOrdenes = $db->query("
            SELECT o.OrderID, o.OrderDate, c.CustomerName
            FROM orders o
            LEFT JOIN customers c ON c.CustomerID = o.CustomerID
            ORDER BY o.OrderDate DESC
            LIMIT 6
        ")->getResultArray();

        return view('layout/header', ['titulo' => 'Dashboard'])
             . view('dashboard/index', compact('stats','top','porCat','ultOrdenes'))
             . view('layout/footer');
    }
}
