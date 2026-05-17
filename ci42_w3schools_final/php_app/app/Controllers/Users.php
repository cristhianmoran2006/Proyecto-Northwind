<?php
namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    private $rules = [
        'username'  => 'required|min_length[3]|max_length[60]',
        'full_name' => 'required|min_length[2]|max_length[120]',
        'role'      => 'required|in_list[admin,empleado,cliente]',
        'status'    => 'required|in_list[activo,inactivo]',
    ];

    /** Devuelve empleados y clientes que NO tienen user vinculado */
    private function unlinked(): array
    {
        $db = \Config\Database::connect();
        $emps = $db->query("
            SELECT e.EmployeeID, e.FirstName, e.LastName
            FROM employees e
            LEFT JOIN users u ON u.employee_id = e.EmployeeID
            WHERE u.id IS NULL
            ORDER BY e.EmployeeID ASC
        ")->getResultArray();
        $cus = $db->query("
            SELECT c.CustomerID, c.CustomerName, c.City, c.Country
            FROM customers c
            LEFT JOIN users u ON u.customer_id = c.CustomerID
            WHERE u.id IS NULL
            ORDER BY c.CustomerID ASC
        ")->getResultArray();
        return ['unlinked_employees' => $emps, 'unlinked_customers' => $cus];
    }

    public function index()
    {
        $items = (new UserModel())->orderBy('id', 'DESC')->findAll();
        return view('layout/header', ['titulo' => 'Usuarios']) .
               view('users/lista', ['items' => $items]) .
               view('layout/footer');
    }

    public function create()
    {
        return view('layout/header', ['titulo' => 'Nuevo usuario']) .
               view('users/create', array_merge($this->unlinked(), ['errores' => [], 'old' => []])) .
               view('layout/footer');
    }

    public function store()
    {
        $rules = $this->rules + ['password' => 'required|min_length[3]'];
        if (!$this->validate($rules)) {
            return view('layout/header', ['titulo' => 'Nuevo usuario']) .
                   view('users/create', array_merge($this->unlinked(), [
                       'errores' => $this->validator->getErrors(),
                       'old'     => $this->request->getPost(),
                   ])) .
                   view('layout/footer');
        }
        $data = $this->request->getPost(['username','full_name','email','role','status']);
        $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);

        $role = $data['role'];
        $empId = (int) $this->request->getPost('employee_id');
        $cusId = (int) $this->request->getPost('customer_id');
        $data['employee_id'] = ($role === 'empleado' && $empId > 0) ? $empId : null;
        $data['customer_id'] = ($role === 'cliente'  && $cusId > 0) ? $cusId : null;

        try {
            (new UserModel())->save($data);
        } catch (\Throwable $e) {
            return redirect()->to('/users/create')->with('error', 'Username ya existe o datos inválidos.');
        }
        return redirect()->to('/users')->with('mensaje', 'Usuario creado correctamente.');
    }

    public function editar($id = null)
    {
        $item = (new UserModel())->find($id);
        if (!$item) return redirect()->to('/users');
        // Para edición, incluir el actualmente vinculado en la lista (no excluirlo)
        $db = \Config\Database::connect();
        $emps = $db->query("
            SELECT e.EmployeeID, e.FirstName, e.LastName
            FROM employees e
            LEFT JOIN users u ON u.employee_id = e.EmployeeID
            WHERE u.id IS NULL OR u.id = ?
            ORDER BY e.EmployeeID ASC", [(int)$id])->getResultArray();
        $cus = $db->query("
            SELECT c.CustomerID, c.CustomerName, c.City, c.Country
            FROM customers c
            LEFT JOIN users u ON u.customer_id = c.CustomerID
            WHERE u.id IS NULL OR u.id = ?
            ORDER BY c.CustomerID ASC", [(int)$id])->getResultArray();
        return view('layout/header', ['titulo' => 'Editar usuario']) .
               view('users/editar', ['item' => $item, 'errores' => [],
                                     'unlinked_employees' => $emps, 'unlinked_customers' => $cus]) .
               view('layout/footer');
    }

    public function update($id = null)
    {
        $model = new UserModel();
        $item  = $model->find($id);
        if (!$item) return redirect()->to('/users');

        if (!$this->validate($this->rules)) {
            return redirect()->back()->withInput()->with('error',
                'Datos inválidos: ' . implode(' · ', $this->validator->getErrors()));
        }
        $data = $this->request->getPost(['username','full_name','email','role','status']);
        $newPass = trim((string) $this->request->getPost('password'));
        if ($newPass !== '') {
            if (strlen($newPass) < 3) {
                return redirect()->back()->with('error', 'La nueva contraseña debe tener al menos 3 caracteres.');
            }
            $data['password'] = password_hash($newPass, PASSWORD_BCRYPT);
        }

        $role = $data['role'];
        $empId = (int) $this->request->getPost('employee_id');
        $cusId = (int) $this->request->getPost('customer_id');
        $data['employee_id'] = ($role === 'empleado' && $empId > 0) ? $empId : null;
        $data['customer_id'] = ($role === 'cliente'  && $cusId > 0) ? $cusId : null;

        $model->update($id, $data);
        return redirect()->to('/users')->with('mensaje', 'Usuario actualizado. Los cambios se aplican al instante.');
    }

    public function delete($id = null)
    {
        if ((int) $id === (int) session()->get('user.id')) {
            return redirect()->to('/users')->with('error', 'No puedes eliminar tu propia cuenta.');
        }
        (new UserModel())->delete($id);
        return redirect()->to('/users')->with('mensaje', 'Usuario eliminado.');
    }
}
