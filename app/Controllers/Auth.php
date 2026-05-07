<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (strtoupper($this->request->getMethod()) === 'POST') {
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            $model = new UserModel();
            $user = $model->getUserByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                $session = session();
                $session->set([
                    'user_id'  => $user['id'],
                    'username' => $user['username'],
                    'role'     => $user['role'],
                    'logged_in' => true
                ]);

                if ($user['role'] === 'admin') {
                    return redirect()->to(site_url('dashboard/admin'));
                } else {
                    return redirect()->to(site_url('dashboard/user'));
                }
            } else {
                return view('login', ['error' => 'Invalid username or password']);
            }
        }

        return view('login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(site_url('auth/login'));
    }
}