<?php
namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Sin sesión → SIEMPRE al login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }
        if (session()->get('user.role') === 'cliente') {
            return redirect()->to('/catalogo');
        }
        return redirect()->to('/dashboard');
    }
}
