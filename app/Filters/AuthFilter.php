<?php
namespace App\Filters;

use App\Models\UsuarioModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Exige sesión iniciada y, opcionalmente, un rol:
 *   'auth'          cualquier usuario activo
 *   'auth:admin'    tipo 1 (Administrador)
 *   'auth:cliente'  tipo 2 (Cliente)
 */
class AuthFilter implements FilterInterface
{
    private const ROLES = ['admin' => UsuarioModel::TIPO_ADMIN, 'cliente' => UsuarioModel::TIPO_CLIENTE];

    public function before(RequestInterface $request, $arguments = null)
    {
        $id   = session()->get('user_id');
        $user = $id ? model(UsuarioModel::class)->find($id) : null;
        if (!$user || (int) $user->estado_usuario !== 1) {
            session()->destroy();
            return redirect()->to('/');
        }
        foreach ($arguments ?? [] as $rol) {
            if (isset(self::ROLES[$rol]) && (int) $user->tipo !== self::ROLES[$rol]) {
                return redirect()->to('/dashboard');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, private');
    }
}
