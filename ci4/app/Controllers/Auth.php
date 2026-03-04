<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('admin/pizza/store'));
        }
        return view('auth/login');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(base_url('admin/pizza/store'));
        }
        return view('auth/register');
    }

    public function registerProcess()
    {
        $rules = [
            'fname' => 'required|min_length[2]|max_length[50]',
            'lname' => 'required|min_length[2]|max_length[50]',
            'email' => 'required|valid_email|is_unique[admins.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
            'gender' => 'required|in_list[Male,Female,Other]',
            'dob' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new AdminModel();
        $data = [
            'fname' => $this->request->getPost('fname'),
            'lname' => $this->request->getPost('lname'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'gender' => $this->request->getPost('gender'),
            'dob' => $this->request->getPost('dob'),
        ];

        $model->save($data);

        return redirect()->to(base_url('login'))->with('success', 'Registration successful. Please login.');
    }

    public function authenticate()
    {
        $session = session();
        $model = new AdminModel();
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $model->where('email', $email)->first();

        if ($admin) {
            if (password_verify($password, $admin['password'])) {
                $session->set([
                    'id' => $admin['id'],
                    'email' => $admin['email'],
                    'isLoggedIn' => true,
                ]);
                if ($admin['email'] === 'admin@gmail.com') {
                    return redirect()->to(base_url('admin/pizza/store'));
                } else {
                    return redirect()->to(base_url('/'));
                }
            } else {
                return redirect()->back()->with('error', 'Invalid email or password.');
            }
        } else {
            return redirect()->back()->with('error', 'Admin not found.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'));
    }
}
