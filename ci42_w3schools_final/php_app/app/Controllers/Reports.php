<?php
namespace App\Controllers;

class Reports extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        // Top ventas por categoría (estados que ya generaron venta efectiva)
        $byCat = $db->query("
            SELECT c.CategoryName, COUNT(DISTINCT od.OrderID) AS pedidos,
                   SUM(od.Quantity) AS unidades,
                   SUM(od.Quantity * p.Price) AS ingresos
            FROM order_details od
            JOIN products p ON p.ProductID = od.ProductID
            JOIN categories c ON c.CategoryID = p.CategoryID
            JOIN orders o ON o.OrderID = od.OrderID
            WHERE o.Status IN ('facturado','enviado','entregado')
            GROUP BY c.CategoryID, c.CategoryName
            ORDER BY ingresos DESC
        ")->getResultArray();

        // Ventas por empleado
        $byEmp = $db->query("
            SELECT CONCAT(e.FirstName,' ',e.LastName) AS empleado,
                   COUNT(o.OrderID) AS pedidos,
                   SUM(o.Total) AS ingresos
            FROM orders o
            JOIN employees e ON e.EmployeeID = o.EmployeeID
            WHERE o.Status IN ('facturado','enviado','entregado')
            GROUP BY e.EmployeeID
            ORDER BY ingresos DESC
        ")->getResultArray();

        // Productos con bajo stock
        $lowStock = $db->table('products p')
            ->select('p.ProductID, p.ProductName, p.Stock, p.Unit, c.CategoryName')
            ->join('categories c', 'c.CategoryID = p.CategoryID', 'left')
            ->where('p.Stock <=', 30)
            ->orderBy('p.Stock', 'ASC')->limit(20)
            ->get()->getResultArray();

        // Pedidos por estado
        $byStatus = $db->query("SELECT Status, COUNT(*) AS total, SUM(Total) AS monto FROM orders GROUP BY Status")->getResultArray();

        // Movimientos de stock recientes
        $stockMoves = $db->table('stock_movements sm')
            ->select('sm.*, p.ProductName')
            ->join('products p', 'p.ProductID = sm.ProductID', 'left')
            ->orderBy('sm.id', 'DESC')->limit(15)
            ->get()->getResultArray();

        return view('layout/header', ['titulo' => 'Reportes'])
             . view('reports/index', compact('byCat','byEmp','lowStock','byStatus','stockMoves'))
             . view('layout/footer');
    }

    public function audit()
    {
        $db = \Config\Database::connect();
        $logs = $db->table('order_logs ol')
            ->select('ol.*, o.CustomerID, c.CustomerName, o.Total')
            ->join('orders o', 'o.OrderID = ol.OrderID', 'left')
            ->join('customers c', 'c.CustomerID = o.CustomerID', 'left')
            ->orderBy('ol.id', 'DESC')
            ->limit(200)
            ->get()->getResultArray();
        return view('layout/header', ['titulo' => 'Auditoría de pedidos'])
             . view('reports/audit', ['logs' => $logs])
             . view('layout/footer');
    }

    /** Reporte solo del empleado actual */
    public function mine()
    {
        $user = session()->get('user');
        $empId = (int) ($user['employee_id'] ?? 0);
        $db = \Config\Database::connect();

        if (!$empId) {
            return view('layout/header', ['titulo' => 'Mis estadísticas'])
                 . '<div class="card"><p>Tu usuario no está vinculado a un empleado.</p></div>'
                 . view('layout/footer');
        }

        $stats = $db->query("
            SELECT COUNT(*) AS total, COALESCE(SUM(Total),0) AS ingresos,
            SUM(CASE WHEN Status='nuevo' THEN 1 ELSE 0 END) AS nuevos,
            SUM(CASE WHEN Status='facturado' THEN 1 ELSE 0 END) AS facturados,
            SUM(CASE WHEN Status='enviado' THEN 1 ELSE 0 END) AS enviados,
            SUM(CASE WHEN Status='entregado' THEN 1 ELSE 0 END) AS completados,
            SUM(CASE WHEN Status='cancelado' THEN 1 ELSE 0 END) AS cancelados
            FROM orders WHERE EmployeeID = $empId
        ")->getRowArray();

        $orders = $db->table('orders o')
            ->select('o.OrderID, o.OrderDate, o.Status, o.Total, c.CustomerName')
            ->join('customers c', 'c.CustomerID = o.CustomerID', 'left')
            ->where('o.EmployeeID', $empId)
            ->orderBy('o.OrderID', 'DESC')->limit(20)
            ->get()->getResultArray();

        return view('layout/header', ['titulo' => 'Mis estadísticas'])
             . view('reports/mine', compact('stats','orders','user'))
             . view('layout/footer');
    }

    /** Bitácora de cambios de admin (solo admin lo ve) */
    public function adminLog()
    {
        if (session()->get('user.role') !== 'admin') return redirect()->to('/dashboard');
        $db = \Config\Database::connect();
        $rows = $db->table('admin_actions')->orderBy('id', 'DESC')->limit(200)->get()->getResultArray();
        return view('layout/header', ['titulo' => 'Log de cambios admin'])
             . view('reports/admin_log', ['rows' => $rows])
             . view('layout/footer');
    }
}
