<?php
namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\SupplierModel;

class Products extends BaseController
{
    private function header() { return view('layout/header', ['titulo' => 'Productos']); }
    private function footer() { return view('layout/footer'); }

    private function extras()
    {
        return [
            'categories' => (new CategoryModel())->findAll(),
            'suppliers'  => (new SupplierModel())->findAll(),
        ];
    }

    private $rules = [
        'ProductName' => 'required|min_length[2]|max_length[255]',
        'SupplierID'  => 'required|integer',
        'CategoryID'  => 'required|integer',
        'Unit'        => 'required|min_length[2]|max_length[255]',
        'Price'       => 'required|numeric|greater_than[0]',
        'Stock'       => 'permit_empty|integer|greater_than_equal_to[0]',
        'ImageURL'    => 'permit_empty|max_length[500]',
    ];

    private function fields(): array
    {
        return ['ProductName','SupplierID','CategoryID','Unit','Price','Stock','ImageURL'];
    }

    public function index()
    {
        $data = $this->extras();
        $data['items'] = (new ProductModel())->orderBy('ProductID','DESC')->findAll();
        return $this->header() . view('products/lista', $data) . $this->footer();
    }

    public function create()
    {
        return $this->header() . view('products/create', array_merge($this->extras(), ['errores'=>[],'old'=>[]])) . $this->footer();
    }

    public function store()
    {
        if (!$this->validate($this->rules)) {
            return $this->header() . view('products/create', array_merge($this->extras(), [
                'errores' => $this->validator->getErrors(), 'old' => $this->request->getPost()
            ])) . $this->footer();
        }
        $data = $this->request->getPost($this->fields());
        $data['Stock'] = (int) ($data['Stock'] ?? 0);
        $data['IsActive'] = 1;
        (new ProductModel())->save($data);
        $newId = (new ProductModel())->getInsertID();

        // Registrar movimiento inicial
        if ($data['Stock'] > 0) {
            \Config\Database::connect()->table('stock_movements')->insert([
                'ProductID'    => $newId,
                'movement_type'=> 'entrada',
                'quantity'     => $data['Stock'],
                'stock_before' => 0,
                'stock_after'  => $data['Stock'],
                'reference'    => 'Alta de producto',
                'user_id'      => (int) session()->get('user.id'),
                'username'     => session()->get('user.username'),
            ]);
        }
        return redirect()->to('/products')->with('mensaje', 'Producto registrado correctamente.');
    }

    public function editar($id = null)
    {
        $item = (new ProductModel())->find($id);
        if (!$item) return redirect()->to('/products')->with('mensaje', 'No encontrado.');
        return $this->header() . view('products/editar', array_merge($this->extras(), ['item'=>$item,'errores'=>[]])) . $this->footer();
    }

    public function update($id = null)
    {
        $model = new ProductModel();
        $item  = $model->find($id);
        if (!$item) return redirect()->to('/products');

        $role = session()->get('user.role');
        $reason = trim((string) $this->request->getPost('admin_reason'));

        // El admin DEBE indicar razón
        if ($role === 'admin' && $reason === '') {
            return redirect()->back()->with('error', 'Debes indicar la razón del cambio (obligatorio para administradores).');
        }

        if (!$this->validate($this->rules)) {
            return $this->header() . view('products/editar', array_merge($this->extras(), [
                'item'    => array_merge($item, $this->request->getPost()),
                'errores' => $this->validator->getErrors()
            ])) . $this->footer();
        }
        $data = $this->request->getPost($this->fields());
        $newStock = (int) ($data['Stock'] ?? $item['Stock']);
        $delta = $newStock - (int) $item['Stock'];

        // Detectar cambios
        $changes = [];
        foreach ($this->fields() as $f) {
            if (isset($data[$f]) && (string)$data[$f] !== (string)($item[$f] ?? '')) {
                $changes[$f] = ['from' => $item[$f] ?? null, 'to' => $data[$f]];
            }
        }

        $model->update($id, $data);

        // Registrar ajuste de stock si cambió
        if ($delta !== 0) {
            \Config\Database::connect()->table('stock_movements')->insert([
                'ProductID'    => $id,
                'movement_type'=> $delta > 0 ? 'entrada' : 'salida',
                'quantity'     => $delta,
                'stock_before' => (int) $item['Stock'],
                'stock_after'  => $newStock,
                'reference'    => 'Ajuste manual',
                'user_id'      => (int) session()->get('user.id'),
                'username'     => session()->get('user.username'),
                'note'         => $reason ?: 'Edición de producto',
            ]);
        }

        // Auditoría admin
        if ($role === 'admin' && !empty($changes)) {
            \Config\Database::connect()->table('admin_actions')->insert([
                'entity_type' => 'product',
                'entity_id'   => $id,
                'action'      => 'update',
                'reason'      => $reason,
                'changes'     => json_encode($changes, JSON_UNESCAPED_UNICODE),
                'user_id'     => (int) session()->get('user.id'),
                'username'    => session()->get('user.username'),
            ]);
        }

        return redirect()->to('/products')->with('mensaje', 'Producto actualizado correctamente.');
    }

    public function delete($id = null)
    {
        $role = session()->get('user.role');
        $reason = trim((string) $this->request->getPost('admin_reason')) ?: trim((string) $this->request->getGet('reason'));
        if ($role === 'admin' && $reason === '') {
            return redirect()->to('/products')->with('error', 'Para eliminar debes pasar una razón en ?reason=...');
        }
        \Config\Database::connect()->table('admin_actions')->insert([
            'entity_type' => 'product',
            'entity_id'   => (int) $id,
            'action'      => 'delete',
            'reason'      => $reason ?: 'Sin razón especificada',
            'user_id'     => (int) session()->get('user.id'),
            'username'    => session()->get('user.username'),
        ]);
        (new ProductModel())->delete($id);
        return redirect()->to('/products')->with('mensaje', 'Producto eliminado.');
    }
}
