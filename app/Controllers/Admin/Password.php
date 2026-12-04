<?php

namespace App\Controllers\Admin;

use App\Models\AdminModel;

class Password extends AdminController
{
    public function edit(): string
    {
        $admin = (new AdminModel())->find(session()->get('admin_id'));

        return $this->render('password', 'Change Password', ['email' => $admin['email'] ?? '']);
    }

    public function email()
    {
        if (! $this->validate(['email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[120]']])) {
            return redirect()->to('admin/password')->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new AdminModel())->update(session()->get('admin_id'), [
            'email' => strtolower((string) $this->request->getPost('email')),
        ]);

        return redirect()->to('admin/password')->with('success', 'Recovery email saved.');
    }

    public function update()
    {
        $rules = [
            'current_password' => ['label' => 'Current password', 'rules' => 'required'],
            'new_password'     => ['label' => 'New password', 'rules' => ['required', 'min_length[8]', 'max_length[72]', 'regex_match[/(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9])/]'],
                'errors' => ['regex_match' => 'The password needs an uppercase letter, a lowercase letter, a number and a special character.']],
            'confirm_password' => ['label' => 'Confirm password', 'rules' => 'required|matches[new_password]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('admin/password')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $admins = new AdminModel();
        $admin  = $admins->find(session()->get('admin_id'));

        if ($admin === null || ! password_verify((string) $this->request->getPost('current_password'), $admin['password_hash'])) {
            return redirect()->to('admin/password')->with('error', 'The current password is wrong.');
        }

        $admins->update($admin['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('admin/password')->with('success', 'Password changed.');
    }
}
