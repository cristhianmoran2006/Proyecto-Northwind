<?php
namespace App\Controllers;

class Profile extends BaseController
{
    private string $uploadPath = FCPATH . 'uploads/';

    public function index()
    {
        $user = session()->get('user');
        $db = \Config\Database::connect();
        $extra = [];

        if (!empty($user['customer_id'])) {
            $extra['customer'] = $db->table('customers')->where('CustomerID', $user['customer_id'])->get(1)->getRowArray();
        }
        if (!empty($user['employee_id'])) {
            $extra['employee'] = $db->table('employees')->where('EmployeeID', $user['employee_id'])->get(1)->getRowArray();
        }
        // Foto de admin u otros
        $extra['profile_photo'] = $db->table('users')->select('profile_photo')->where('id', $user['id'])->get(1)->getRow()->profile_photo ?? null;

        if ($user['role'] === 'cliente') {
            $extra['my_orders']  = (int) $db->table('orders')->where('CustomerID', $user['customer_id'] ?? 0)->countAllResults();
            $extra['my_total']   = (float) ($db->table('orders')->selectSum('Total')->where('CustomerID', $user['customer_id'] ?? 0)->get(1)->getRow()->Total ?? 0);
        }
        if ($user['role'] === 'empleado' && !empty($user['employee_id'])) {
            $extra['handled']    = (int) $db->table('orders')->where('EmployeeID', $user['employee_id'])->countAllResults();
            $extra['handled_total'] = (float) ($db->table('orders')->selectSum('Total')->where('EmployeeID', $user['employee_id'])->get(1)->getRow()->Total ?? 0);
        }

        return view('layout/header', ['titulo' => 'Mi perfil'])
             . view('profile/index', $extra)
             . view('layout/footer');
    }

    public function uploadPhoto()
    {
        $user = session()->get('user');
        $foto = $this->request->getFile('Photo');

        if (!$foto || !$foto->isValid() || $foto->hasMoved()) {
            return redirect()->to('/perfil')->with('error', 'Selecciona una imagen válida.');
        }
        if (!$this->validate(['Photo' => 'is_image[Photo]|max_size[Photo,2048]|mime_in[Photo,image/png,image/jpg,image/jpeg,image/gif,image/webp]'])) {
            return redirect()->to('/perfil')->with('error', 'La imagen debe ser PNG/JPG/GIF/WEBP de máximo 2MB.');
        }

        $nombre = time() . '_' . $foto->getRandomName();
        $foto->move($this->uploadPath, $nombre);
        $db = \Config\Database::connect();

        // Guardar según el vínculo del usuario
        if (!empty($user['employee_id'])) {
            $prev = $db->table('employees')->select('Photo')->where('EmployeeID', $user['employee_id'])->get(1)->getRow();
            if ($prev && !empty($prev->Photo) && file_exists($this->uploadPath . $prev->Photo)) @unlink($this->uploadPath . $prev->Photo);
            $db->table('employees')->where('EmployeeID', $user['employee_id'])->update(['Photo' => $nombre]);
        } elseif (!empty($user['customer_id'])) {
            $prev = $db->table('customers')->select('Photo')->where('CustomerID', $user['customer_id'])->get(1)->getRow();
            if ($prev && !empty($prev->Photo) && file_exists($this->uploadPath . $prev->Photo)) @unlink($this->uploadPath . $prev->Photo);
            $db->table('customers')->where('CustomerID', $user['customer_id'])->update(['Photo' => $nombre]);
        } else {
            $prev = $db->table('users')->select('profile_photo')->where('id', $user['id'])->get(1)->getRow();
            if ($prev && !empty($prev->profile_photo) && file_exists($this->uploadPath . $prev->profile_photo)) @unlink($this->uploadPath . $prev->profile_photo);
            $db->table('users')->where('id', $user['id'])->update(['profile_photo' => $nombre]);
        }

        return redirect()->to('/perfil')->with('mensaje', 'Foto de perfil actualizada.');
    }
}
