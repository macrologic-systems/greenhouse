<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ActivityLog;
use App\Models\User;
use CodeIgniter\HTTP\ResponseInterface;

class Profile extends BaseController
{
    protected $userModel;
    protected $activityLog;
    public function __construct()
    {
        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
    }
    public function index()
    {

        $user = $this->userModel->find(session('user_id'));

        $activity = $this->activityLog->getUserActivityLogs(session('user_id'), 5);

        //get username 
        foreach ($activity as &$log) {
            $log['username'] = $this->userModel->find($log['user_id'])['name'] ?? 'Unknown';
        }

        return view('profile/index', [
            'title' => 'My Profile',
            'heading' => 'My Profile',
            'breadcrumb' => 'Profile',
            'user' => $user,
            'activity' => $activity
        ]);
    }

    public function update()
    {
        $userId = session()->get('user_id');

        $data = $this->request->getPost();

        log_message("info", "Data received for profile update: " . print_r($data, true));

        // check if password is being changed, if empty, skip password update
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'username' => $data['username'],
        ];

        $this->userModel->update($userId, $updateData);

        log_activity("Updated profile information");

        return redirect()->route('profile')->with('success', 'Profile updated successfully');
    }
}
