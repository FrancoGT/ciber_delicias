<?php
namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('login/index');
    }

    public function login()
    {
        $rules = [
            'username' => ['label' => 'Usuario', 'rules' => 'required'],
            'password' => ['label' => 'Contraseña', 'rules' => 'required'],
        ];
        $messages = [
            'username' => ['required' => 'Usuario debe ser ingresado'],
            'password' => ['required' => 'Contraseña debe ser ingresada'],
        ];
        if (!$this->validate($rules, $messages)) {
            return redirect()->to('/login')->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = model(UsuarioModel::class)->autenticar(
            trim((string) $this->request->getPost('username')),
            (string) $this->request->getPost('password')
        );
        if (!$user) {
            return redirect()->to('/login')->withInput()
                ->with('error', 'Usuario y/o contraseña incorrectos o el Usuario esta Inactivo!');
        }

        session()->regenerate(true);
        session()->set([
            'user_id'   => (int) $user->id_user,
            'user_name' => $user->username,
            'nombres'   => $user->nombres,
            'apellidos' => $user->apellidos,
            'telefono'  => $user->telefono,
            'email'     => $user->email,
            'tipo'      => (int) $user->tipo,
        ]);
        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
