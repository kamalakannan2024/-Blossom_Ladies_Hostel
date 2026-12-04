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

        $link = site_url('admin/reset/' . $token);

        // Mail apps ignore stylesheets, so the button is styled inline.
        $html = '<div style="font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#333">'
            . '<p>Hello ' . esc($admin['username']) . ',</p>'
            . '<p>Click the button below to set a new password. It is valid for 1 hour.</p>'
            . '<p style="margin:24px 0"><a href="' . esc($link, 'attr') . '" style="display:inline-block;padding:12px 28px;border-radius:8px;background:#FF007F;color:#ffffff;font-weight:bold;text-decoration:none">Reset Password</a></p>'
            . '<p>If the button does not work, copy this link into your browser:<br><a href="' . esc($link, 'attr') . '">' . esc($link) . '</a></p>'
            . '<p>If you did not ask for this, you can ignore this email.</p>'
            . '</div>';

        $mail = service('email');
        $mail->setMailType('html');
        $mail->setTo($admin['email']);
        $mail->setSubject('Reset your Blossom admin password');
        $mail->setMessage($html);
        $mail->setAltMessage("Hello {$admin['username']},

Use this link to set a new password (valid for 1 hour):
"
            . $link
            . "

If you did not ask for this, you can ignore this email.");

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
            'password'         => ['label' => 'Password', 'rules' => ['required', 'min_length[8]', 'max_length[72]', 'regex_match[/(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9])/]'],
                'errors' => ['regex_match' => 'The password needs an uppercase letter, a lowercase letter, a number and a special character.']],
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
