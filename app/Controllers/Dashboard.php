<?php

namespace App\Controllers;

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

        return view('dashboard_admin');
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