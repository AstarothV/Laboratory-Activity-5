<?php

namespace App\Controllers;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function admin()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('auth/login'));
        }

        if (session()->get('role') !== 'admin') {
            return view('unauthorized');
        }

        // 1. Instantiate the Model
        $model = new UserModel();

        // 2. Fetch all users from the database
        $data['users'] = $model->findAll();

        // 3. Pass the $data array to the view
        return view('dashboard_admin', $data);
    }

    public function user()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(site_url('auth/login'));
        }

        if (session()->get('role') !== 'user') {
            return view('unauthorized');
        }

        return view('dashboard_user');
    }
}