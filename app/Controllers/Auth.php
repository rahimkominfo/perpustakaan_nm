<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login(): string
    {
        // If already logged in, redirect to dashboard
        if ($this->session->get('user_id')) {
            $role = $this->session->get('user_role');
            return redirect()->to(base_url($role === 'admin' ? 'admin/dashboard' : 'member/dashboard'));
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'identity' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $identity  = $this->request->getPost('identity');
        $password  = $this->request->getPost('password');

        $user = $userModel->findByIdentity($identity);

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email/username atau password salah.');
        }

        if (!$user['is_active']) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda telah dinonaktifkan.');
        }

        // Set session data
        $this->session->set([
            'user_id'   => $user['id'],
            'user_name' => $user['full_name'],
            'user_role' => $user['role'],
            'username'  => $user['username'],
            'avatar'    => $user['avatar'],
            'logged_in' => true,
        ]);

        // Redirect based on role
        if ($user['role'] === 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('success', 'Selamat datang, ' . $user['full_name'] . '!');
        }
        return redirect()->to(base_url('member/dashboard'))->with('success', 'Selamat datang, ' . $user['full_name'] . '!');
    }

    public function register(): string
    {
        if ($this->session->get('user_id')) {
            return redirect()->to(base_url('member/dashboard'));
        }

        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'full_name'        => 'required|min_length[3]|max_length[150]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'username'         => 'required|min_length[3]|max_length[50]|is_unique[users.username]|alpha_dash',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Email sudah terdaftar.',
            ],
            'username' => [
                'is_unique' => 'Username sudah digunakan.',
            ],
            'confirm_password' => [
                'matches' => 'Konfirmasi password tidak cocok.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $userModel->insert([
            'full_name' => $this->request->getPost('full_name'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'), // Hashed by model callback
            'role'      => 'member',
            'is_active' => 1,
        ]);

        return redirect()->to(base_url('login'))->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        $this->session->destroy();
        return redirect()->to(base_url('login'))->with('success', 'Anda telah berhasil logout.');
    }
}
