<?php
// app/Controllers/AuthController.php

namespace App\Controllers;

use App\Services\AuthService;
use App\Services\ValidationService;
use App\Models\User;

class AuthController
{
    private AuthService $auth;

    public function __construct()
    {
        $this->auth = new AuthService();
    }

    public function showLogin(): void
    {
        if (is_logged_in()) {
            redirect(is_admin() ? 'admin/dashboard' : 'participant/dashboard');
        }
        view('auth.login', ['title' => 'Login']);
    }

    public function login(): void
    {
        require_csrf();
        $email    = sanitize_string($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $v = ValidationService::make(['email' => $email, 'password' => $password])
            ->required('email',    'Email')
            ->required('password', 'Password')
            ->email('email', 'Email');

        if ($v->fails()) {
            $_SESSION['old'] = ['email' => $email];
            $_SESSION['errors'] = $v->errors();
            redirect('login');
        }

        $result = $this->auth->attempt($email, $password);

        if (! $result['success']) {
            $_SESSION['old'] = ['email' => $email];
            flash_set('error', $result['error']);
            redirect('login');
        }

        $user = $result['user'];
        if ($user['role'] === 'admin') {
            flash_set('success', 'Welcome back, ' . $user['full_name'] . '!');
            redirect('admin/dashboard');
        } else {
            flash_set('success', 'Welcome back, ' . $user['full_name'] . '!');
            redirect('participant/dashboard');
        }
    }

    public function logout(): void
    {
        $this->auth->logout();
        flash_set('success', 'You have been logged out successfully.');
        redirect('login');
    }
}
