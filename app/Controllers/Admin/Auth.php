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

    public function forgot(): string
    {
        return $this->render('auth/forgot', 'Forgot Password');
    }

    public function sendReset()
    {
        if (! service('throttler')->check('forgot-' . md5($this->request->getIPAddress()), 3, MINUTE)) {
            return redirect()->to('admin/forgot')->with('error', 'Too many attempts. Please wait a minute and try again.');
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));

        if (! service('validation')->check($email, 'required|valid_email|max_length[120]')) {
            return redirect()->to('admin/forgot')->withInput()->with('error', 'Enter a valid email address, such as name@example.com.');
        }

        $admin = (new AdminModel())->where('email', $email)->first();

        if ($admin === null) {
            return redirect()->to('admin/forgot')->withInput()->with('error', 'This email does not match the admin account.');
        }

        $token = bin2hex(random_bytes(32));
        $db    = db_connect();

        $db->table('password_resets')->where('admin_id', $admin['id'])->delete();
        $db->table('password_resets')->insert([
            'admin_id'   => $admin['id'],
            'token_hash' => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + 3600),
        ]);

        $mail = service('email');
        $mail->setTo($admin['email']);
        $mail->setSubject('Reset your Blossom admin password');
        $mail->setMessage("Hello {$admin['username']},\n\nUse this link to set a new password (valid for 1 hour):\n"
            . site_url('admin/reset/' . $token)
            . "\n\nIf you did not ask for this, you can ignore this email.");

        if (! $mail->send(false)) {
            log_message('error', 'Password reset email could not be sent: ' . $mail->printDebugger(['headers']));

            return redirect()->to('admin/forgot')->withInput()->with('error', 'The reset email could not be sent. Please try again later.');
        }

        return redirect()->to('admin/forgot')->with('success', 'If that email belongs to an admin account, a reset link has been sent. It is valid for 1 hour.');
    }

    public function reset(string $token)
    {
        if ($this->resetFor($token) === null) {
            return redirect()->to('admin/forgot')->with('error', 'This reset link is invalid or has expired. Please request a new one.');
        }

        return $this->render('auth/reset', 'Set New Password', ['token' => $token]);
    }

    public function resetPassword(string $token)
    {
        $reset = $this->resetFor($token);

        if ($reset === null) {
            return redirect()->to('admin/forgot')->with('error', 'This reset link is invalid or has expired. Please request a new one.');
        }

        $rules = [
            'password'         => ['label' => 'Password', 'rules' => 'required|min_length[8]|max_length[72]'],
            'confirm_password' => ['label' => 'Confirm password', 'rules' => 'required|matches[password]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/reset/' . $token)->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new AdminModel())->update($reset['admin_id'], [
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);
        db_connect()->table('password_resets')->where('admin_id', $reset['admin_id'])->delete();

        return redirect()->to('admin/login')->with('success', 'Password changed. Please sign in.');
    }

    /** The unexpired reset row for a link token, or null. */
    private function resetFor(string $token): ?array
    {
        return db_connect()->table('password_resets')
            ->where('token_hash', hash('sha256', $token))
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->get()->getRowArray();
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
