<?php

namespace App\Controllers\Admin;

use App\Models\AdminModel;

class Auth extends AdminController
{
    public function login()
    {
        if (session()->get('admin_id')) {
            return redirect()->to('admin');
        }

        return $this->render('login', 'Admin Login');
    }

    public function attempt()
    {
        // At most 5 attempts a minute from one address.
        if (! service('throttler')->check('login-' . md5($this->request->getIPAddress()), 5, MINUTE)) {
            return redirect()->to('admin/login')->with('error', 'Too many attempts. Please wait a minute and try again.');
        }

        $username = (string) $this->request->getPost('username');
        $password = (string) $this->request->getPost('password');
        $admin    = (new AdminModel())->where('username', $username)->first();

        if ($admin === null || ! password_verify($password, $admin['password_hash'])) {
            return redirect()->to('admin/login')->withInput()->with('error', 'Wrong username or password.');
        }

        session()->regenerate(true);
        session()->set(['admin_id' => $admin['id'], 'admin_name' => $admin['username']]);

        return redirect()->to('admin');
    }

    public function logout()
    {
        session()->remove(['admin_id', 'admin_name']);
        session()->regenerate(true);

        return redirect()->to('admin/login')->with('success', 'You have been signed out.');
    }
}
