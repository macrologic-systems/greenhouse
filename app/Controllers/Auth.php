<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\OTP;
use App\Controllers\Notifications;

class Auth extends BaseController
{
    protected $userModel;
    protected $otpModel;
    protected $notificationsController;

    public function __construct()
    {
        $this->userModel = new User();
        $this->otpModel = new OTP();
        $this->notificationsController = new Notifications();
    }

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
        log_activity('User logged in: ' . $user['username']);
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
     * Handle password reset request - verify username and send OTP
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

        if (empty($user['phone'])) {
            return redirect()->back()->with('error', 'Phone number not found in your profile');
        }

        // Delete any existing unverified OTPs for this user
        $this->otpModel->deleteUserOTPs($user['user_id']);

        // Generate OTP (4-digit code) with 5-minute expiry
        $otp = $this->otpModel->generateOTP($user['user_id'], $user['phone']);

        // Send OTP via SMS using Notifications controller
        try {
            $otpMessage = "Your Greenhouse Management OTP is: {$otp}. Valid for 5 minutes.";
            $this->notificationsController->sendOTP($user['phone'], $otpMessage);
        } catch (\Exception $e) {
            log_message('error', 'Failed to send OTP: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to send OTP. Please try again later.');
        }

        // Store user info in session for verification
        session()->set([
            'otp_user_id' => $user['user_id'],
            'otp_phone' => $this->maskPhone($user['phone']),
        ]);

        return redirect()->to(route_to('auth.verify_otp'))
                        ->with('success', 'OTP sent to your registered phone number');
    }

    /**
     * Show OTP verification form
     */
    public function verify_otp()
    {
        if (!session('otp_user_id')) {
            return redirect()->to(route_to('auth.forgot_password'))
                            ->with('error', 'Session expired. Please try again');
        }

        return view('auth/verify_otp', [
            'phone' => session('otp_phone')
        ]);
    }

    /**
     * Handle OTP verification
     */
    public function check_otp()
    {
        $otp = $this->request->getPost('otp');
        $userId = session('otp_user_id');

        if (empty($otp)) {
            return redirect()->back()->with('error', 'OTP is required');
        }

        if (!$userId) {
            return redirect()->to(route_to('auth.forgot_password'))
                            ->with('error', 'Session expired. Please try again');
        }

        // Verify OTP using OTP model
        if (!$this->otpModel->verifyOTP($userId, $otp)) {
            return redirect()->back()->with('error', 'Invalid or expired OTP');
        }

        // OTP verified, now allow password reset
        session()->set(['otp_verified' => true]);

        return redirect()->to(route_to('auth.reset_password'))
                        ->with('success', 'OTP verified. Please set your new password');
    }

    /**
     * Show reset password form
     */
    public function reset_password()
    {
        if (!session('otp_verified') || !session('otp_user_id')) {
            return redirect()->to(route_to('auth.forgot_password'))
                            ->with('error', 'Please verify OTP first');
        }

        return view('auth/new_password');
    }

    /**
     * Handle new password save
     */
    public function save_password()
    {
        $userId = session('otp_user_id');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm_password');

        if (!$userId || !session('otp_verified')) {
            return redirect()->to(route_to('auth.forgot_password'))
                            ->with('error', 'Invalid session. Please try again');
        }

        if (empty($password) || empty($confirmPassword)) {
            return redirect()->back()->with('error', 'Password fields are required');
        }

        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match');
        }

        if (strlen($password) < 6) {
            return redirect()->back()->with('error', 'Password must be at least 6 characters');
        }

        // Update password
        if ($this->userModel->update($userId, ['password' => $password])) {
            // Delete all OTPs for this user
            $this->otpModel->deleteUserOTPs($userId);

            // Clear session
            session()->remove(['otp_user_id', 'otp_verified', 'otp_phone']);
            log_activity('User reset password: ' . $this->userModel->find($userId)['username']);

            return redirect()->to(route_to('auth.login'))
                            ->with('success', 'Password reset successfully. Please login with your new password');
        }

        return redirect()->back()->with('error', 'Failed to update password');
    }

    /**
     * Mask phone number for display (show last 4 digits)
     */
    private function maskPhone(?string $phone): string
    {
        if (!$phone) {
            return 'your phone';
        }

        // Keep only digits
        $digits = preg_replace('/\D/', '', $phone);

        if (strlen($digits) >= 4) {
            return '****' . substr($digits, -4);
        }

        return '****' . $digits;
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
