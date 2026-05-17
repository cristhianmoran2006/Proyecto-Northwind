<?php
namespace App\Controllers;
use App\Models\CustomerModel;

class Customers extends BaseController
{
    private function header() { return view('layout/header', ['titulo' => 'Clientes']); }
    private function footer() { return view('layout/footer'); }

    private string $uploadPath = FCPATH . 'uploads/';

    private $rules = [
        'CustomerName' => 'required|min_length[2]|max_length[255]',
        'ContactName'  => 'required|min_length[2]|max_length[255]',
        'Address'      => 'required|min_length[3]|max_length[255]',
        'City'         => 'required|min_length[2]|max_length[255]',
        'PostalCode'   => 'required|max_length[20]',
        'Country'      => 'required|min_length[2]|max_length[255]',
    ];

    private function subirFoto(): ?string
    {
        $foto = $this->request->getFile('Photo');
        if (!$foto || !$foto->isValid() || $foto->hasMoved()) return null;
        $nombre = time() . '_' . $foto->getRandomName();
        $foto->move($this->uploadPath, $nombre);
        return $nombre;
    }

    public function index()
    {
        $data['items'] = (new CustomerModel())->orderBy('CustomerID','DESC')->findAll();
        return $this->header() . view('customers/lista', $data) . $this->footer();
    }

    public function create()
    {
        return $this->header() . view('customers/create', ['errores'=>[],'old'=>[]]) . $this->footer();
    }

    public function store()
    {
        $foto = $this->request->getFile('Photo');
        $hayFoto = $foto && $foto->isValid() && !$foto->hasMoved();
        $rules = $this->rules;
        if ($hayFoto) $rules['Photo'] = 'is_image[Photo]|max_size[Photo,2048]';
        if (!$this->validate($rules)) {
            return $this->header() . view('customers/create', [
                'errores' => $this->validator->getErrors(), 'old' => $this->request->getPost()
            ]) . $this->footer();
        }
        $datos = $this->request->getPost(['CustomerName','ContactName','Address','City','PostalCode','Country']);
        if ($hayFoto) $datos['Photo'] = $this->subirFoto();
        (new CustomerModel())->save($datos);
        return redirect()->to('/customers')->with('mensaje', 'Cliente registrado correctamente.');
    }

    public function editar($id = null)
    {
        $item = (new CustomerModel())->find($id);
        if (!$item) return redirect()->to('/customers')->with('mensaje', 'No encontrado.');
        return $this->header() . view('customers/editar', ['item'=>$item,'errores'=>[]]) . $this->footer();
    }

    public function update($id = null)
    {
        $model = new CustomerModel();
        $item  = $model->find($id);
        if (!$item) return redirect()->to('/customers');

        $role = session()->get('user.role');
        $reason = trim((string) $this->request->getPost('admin_reason'));
        if ($role === 'admin' && $reason === '') {
            return redirect()->back()->with('error', 'Debes indicar la razón del cambio (obligatorio para administradores).');
        }

        $foto = $this->request->getFile('Photo');
        $hayFoto = $foto && $foto->isValid() && !$foto->hasMoved();
        $rules = $this->rules;
        if ($hayFoto) $rules['Photo'] = 'is_image[Photo]|max_size[Photo,2048]';

        if (!$this->validate($rules)) {
            return $this->header() . view('customers/editar', [
                'item'    => array_merge($item, $this->request->getPost()),
                'errores' => $this->validator->getErrors()
            ]) . $this->footer();
        }
        $datos = $this->request->getPost(['CustomerName','ContactName','Address','City','PostalCode','Country']);

        $changes = [];
        foreach ($datos as $k=>$v) {
            if ((string)$v !== (string)($item[$k] ?? '')) $changes[$k] = ['from'=>$item[$k]??null,'to'=>$v];
        }

        if ($hayFoto) {
            if (!empty($item['Photo']) && file_exists($this->uploadPath . $item['Photo'])) {
                @unlink($this->uploadPath . $item['Photo']);
            }
            $datos['Photo'] = $this->subirFoto();
            $changes['Photo'] = ['from'=>$item['Photo']??null,'to'=>$datos['Photo']];
        }

        $model->update($id, $datos);

        if ($role === 'admin' && !empty($changes)) {
            \Config\Database::connect()->table('admin_actions')->insert([
                'entity_type' => 'customer',
                'entity_id'   => (int)$id,
                'action'      => 'update',
                'reason'      => $reason,
                'changes'     => json_encode($changes, JSON_UNESCAPED_UNICODE),
                'user_id'     => (int) session()->get('user.id'),
                'username'    => session()->get('user.username'),
            ]);
        }
        return redirect()->to('/customers')->with('mensaje', 'Cliente actualizado correctamente.');
    }

    public function delete($id = null)
    {
        $role = session()->get('user.role');
        $reason = trim((string) $this->request->getGet('reason'));
        if ($role === 'admin' && $reason === '') {
            return redirect()->to('/customers')->with('error', 'Para eliminar debes pasar una razón en ?reason=...');
        }
        $item = (new CustomerModel())->find($id);
        if ($item && !empty($item['Photo']) && file_exists($this->uploadPath . $item['Photo'])) {
            @unlink($this->uploadPath . $item['Photo']);
        }
        \Config\Database::connect()->table('admin_actions')->insert([
            'entity_type' => 'customer',
            'entity_id'   => (int) $id,
            'action'      => 'delete',
            'reason'      => $reason ?: 'Sin razón especificada',
            'user_id'     => (int) session()->get('user.id'),
            'username'    => session()->get('user.username'),
        ]);
        (new CustomerModel())->delete($id);
        return redirect()->to('/customers')->with('mensaje', 'Cliente eliminado.');
    }
}
