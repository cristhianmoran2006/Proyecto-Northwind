<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        // Si entras a /login estando autenticado, te mando al dashboard sin descartar la sesión
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login', ['error' => session()->getFlashdata('error')]);
    }

    public function attempt()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        // SIEMPRE invalidar cualquier sesión previa al intentar login
        session()->remove(['isLoggedIn', 'user']);
        session()->regenerate(true);

        if ($username === '' || $password === '') {
            return redirect()->to('/login')->with('error', 'Usuario y contraseña son obligatorios.');
        }

        $user = (new UserModel())->findByUsername($username);
        if (!$user) {
            return redirect()->to('/login')->with('error', 'Credenciales inválidas.');
        }
        if ($user['status'] !== 'activo') {
            return redirect()->to('/login')->with('error', 'Tu cuenta está inactiva. Contacta al administrador.');
        }
        if (!password_verify($password, $user['password'])) {
            return redirect()->to('/login')->with('error', 'Credenciales inválidas.');
        }

        (new UserModel())->touchLogin((int) $user['id']);

        session()->set([
            'isLoggedIn' => true,
            'user' => [
                'id'        => (int) $user['id'],
                'username'  => $user['username'],
                'full_name' => $user['full_name'],
                'email'     => $user['email'],
                'role'      => $user['role'],
                'customer_id' => $user['customer_id'] ?? null,
                'employee_id' => $user['employee_id'] ?? null,
            ],
        ]);

        if ($user['role'] === 'cliente') {
            return redirect()->to('/catalogo')->with('mensaje', 'Bienvenido, ' . $user['full_name']);
        }
        return redirect()->to('/dashboard')->with('mensaje', 'Bienvenido, ' . $user['full_name']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('mensaje', 'Sesión cerrada correctamente.');
    }
}
