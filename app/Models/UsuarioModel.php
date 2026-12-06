<?php
namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    public const TIPO_ADMIN   = 1;
    public const TIPO_CLIENTE = 2;

    protected $table         = 'tbl_users';
    protected $primaryKey    = 'id_user';
    protected $returnType    = 'object';
    protected $allowedFields = ['username', 'password', 'nombres', 'apellidos', 'telefono', 'email', 'tipo', 'estado_usuario'];

    /**
     * Devuelve el usuario activo si la clave es correcta, o null.
     * Acepta las claves MD5 heredadas de la versión CI3 y las convierte
     * a password_hash() en el primer inicio de sesión correcto.
     */
    public function autenticar(string $username, string $password): ?object
    {
        $user = $this->where('username', $username)->where('estado_usuario', 1)->first();
        if (!$user) {
            return null;
        }
        if (password_verify($password, $user->password)) {
            if (password_needs_rehash($user->password, PASSWORD_DEFAULT)) {
                $this->update($user->id_user, ['password' => password_hash($password, PASSWORD_DEFAULT)]);
            }
            return $user;
        }
        if (preg_match('/^[a-f0-9]{32}$/i', $user->password) && hash_equals(strtolower($user->password), md5($password))) {
            $this->update($user->id_user, ['password' => password_hash($password, PASSWORD_DEFAULT)]);
            return $user;
        }
        return null;
    }
}
