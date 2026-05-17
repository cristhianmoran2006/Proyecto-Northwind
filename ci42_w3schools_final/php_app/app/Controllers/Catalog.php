<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\SupplierModel;

class Catalog extends BaseController
{
    private array $imgs = [
        'https://images.unsplash.com/photo-1611698529145-9fabdd4720c4?crop=entropy&cs=srgb&fm=jpg&w=600&q=70',
        'https://images.unsplash.com/photo-1533920770382-cc31b3447ab8?crop=entropy&cs=srgb&fm=jpg&w=600&q=70',
        'https://images.unsplash.com/photo-1621873495868-6c5774cf6012?crop=entropy&cs=srgb&fm=jpg&w=600&q=70',
        'https://images.unsplash.com/photo-1591621542147-c6d86381dc13?crop=entropy&cs=srgb&fm=jpg&w=600&q=70',
        'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?crop=entropy&cs=srgb&fm=jpg&w=600&q=70',
        'https://images.unsplash.com/photo-1542838132-92c53300491e?crop=entropy&cs=srgb&fm=jpg&w=600&q=70',
    ];

    public function index()
    {
        $cats = (new CategoryModel())->findAll();
        $sups = (new SupplierModel())->findAll();
        return view('layout/header', ['titulo' => 'Catálogo de Productos'])
             . view('catalogo/index', ['categories' => $cats, 'suppliers' => $sups, 'imgs' => $this->imgs])
             . view('layout/footer');
    }

    /** Endpoint AJAX: búsqueda en tiempo real */
    public function search()
    {
        $q   = trim((string) $this->request->getGet('q'));
        $cat = (int) $this->request->getGet('cat');
        $sup = (int) $this->request->getGet('sup');

        $builder = (new ProductModel())
            ->select('products.*, c.CategoryName, s.SupplierName')
            ->join('categories c', 'c.CategoryID = products.CategoryID', 'left')
            ->join('suppliers s', 's.SupplierID = products.SupplierID', 'left');

        if ($q !== '') {
            $builder->groupStart()
                ->like('ProductName', $q)
                ->orLike('Unit', $q)
                ->orLike('c.CategoryName', $q)
                ->orLike('s.SupplierName', $q)
                ->groupEnd();
        }
        if ($cat > 0) $builder->where('products.CategoryID', $cat);
        if ($sup > 0) $builder->where('products.SupplierID', $sup);

        // Mostrar agotados al final
        $items = $builder->where('products.IsActive', 1)->orderBy('products.Stock', 'DESC')->orderBy('ProductName', 'ASC')->limit(120)->findAll();

        // Asignar imagen pseudo-aleatoria estable por id (fallback si ImageURL es null)
        foreach ($items as &$it) {
            if (empty($it['ImageURL'])) {
                $it['_img'] = $this->imgs[$it['ProductID'] % count($this->imgs)];
            } else {
                $it['_img'] = $it['ImageURL'];
            }
        }
        return $this->response->setJSON(['ok' => true, 'count' => count($items), 'items' => $items]);
    }
}
