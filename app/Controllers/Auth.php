<?php

namespace App\Controllers;

use App\Models\User;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Show login form
     */
    public function login()
    {
        return view('auth/login');
    }

    /**
     * Handle login authentication
     */
    public function authenticate()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'Username and password are required');
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user) {
            return redirect()->back()->with('error', 'Username not found');
        }

        if (!$this->userModel->verifyPassword($password, $user['password'])) {
            return redirect()->back()->with('error', 'Invalid password');
        }

        // Set session
        session()->set([
            'user_id' => $user['user_id'],
            'username' => $user['username'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to(route_to('dashboard'))->with('success', 'Welcome ' . $user['name']);
    }

    /**
     * Show forgot password form
     */
    public function forgot_password()
    {
        return view('auth/confirm_user');
    }

    /**
     * Handle password reset request
     */
    public function confirm_user()
    {
        $username = $this->request->getPost('username');

        if (empty($username)) {
            return redirect()->back()->with('error', 'Username is required');
        }

        $user = $this->userModel->findByUsername($username);

        if (!$user) {
            return redirect()->back()->with('error', 'Username not found');
        }

        // Generate reset token
        $token = $this->userModel->generateResetToken($user['user_id']);

        // TODO: Send email with reset link
        // For now, we'll store the token and redirect to reset form
        // In production, send this via email: route_to('auth.reset_password', $token)

        session()->set(['reset_token' => $token, 'reset_user_id' => $user['user_id']]);

        return redirect()->to(route_to('auth.reset_password', $token))
                        ->with('success', 'Token generated. Please set your new password');
    }

    /**
     * Show reset password form
     */
    public function reset_password($token = null)
    {
        // Verify token is valid
        $user = $this->userModel->verifyResetToken($token);

        if (!$user) {
            return redirect()->to(route_to('auth.login'))->with('error', 'Invalid or expired reset token');
        }

        return view('auth/new_password', ['token' => $token, 'user' => $user]);
    }

    /**
     * Handle new password save
     */
    public function save_password()
    {
        $token = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if (empty($password) || empty($confirmPassword)) {
            return redirect()->back()->with('error', 'Password fields are required');
        }

        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match');
        }

        if (strlen($password) < 6) {
            return redirect()->back()->with('error', 'Password must be at least 6 characters');
        }

        // Verify token
        $user = $this->userModel->verifyResetToken($token);

        if (!$user) {
            return redirect()->to(route_to('auth.login'))->with('error', 'Invalid or expired reset token');
        }

        // Update password
        if ($this->userModel->update($user['user_id'], ['password' => $password])) {
            // Clear reset token
            $this->userModel->clearResetToken($user['user_id']);

            return redirect()->to(route_to('auth.login'))
                            ->with('success', 'Password reset successfully. Please login with your new password');
        }

        return redirect()->back()->with('error', 'Failed to update password');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to(route_to('auth.login'))->with('success', 'You have been logged out');
    }
}
