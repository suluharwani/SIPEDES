<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required|max_length[100]',
            'password' => 'required',
        ];
        if (! $this->validateData($this->request->getPost(), $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = (new UserModel())->where('email', $username)->first();
        if (! $user) {
            $user = (new UserModel())->where('name', $username)->first();
        }
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau kata sandi tidak tepat.');
        }
        session()->regenerate();
        session()->set(['admin_id' => $user['id'], 'admin_name' => $user['name']]);
        return redirect()->to(site_url('admin'));
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url())->with('success', 'Anda telah keluar.');
    }
}
