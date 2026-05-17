<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\UserModel;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login')->with('error', 'Debes iniciar sesión.');
        }

        // Evitar que el navegador cachee páginas autenticadas (back button no muestra contenido stale)
        $response = service('response');
        $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->setHeader('Pragma', 'no-cache');
        $response->setHeader('Expires', '0');

        // Revalidar usuario en cada request: si el admin lo desactivó o eliminó, kick out
        $userId = (int) $session->get('user.id');
        $fresh = (new UserModel())->find($userId);
        if (!$fresh || $fresh['status'] !== 'activo') {
            $session->destroy();
            return redirect()->to('/login')->with('error', 'Tu cuenta fue desactivada por el administrador.');
        }

        // Refrescar datos vivos en sesión (full_name, role, vínculos) — admin cambia algo → instantáneo
        $session->set('user', [
            'id'          => (int) $fresh['id'],
            'username'    => $fresh['username'],
            'full_name'   => $fresh['full_name'],
            'email'       => $fresh['email'],
            'role'        => $fresh['role'],
            'customer_id' => $fresh['customer_id'] ?? null,
            'employee_id' => $fresh['employee_id'] ?? null,
        ]);

        if (!empty($arguments)) {
            if (!in_array($fresh['role'], $arguments, true)) {
                return redirect()->to('/dashboard')->with('error', 'No tienes permiso para acceder a esa sección.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
