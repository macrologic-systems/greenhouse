<?php

namespace App\Controllers;

use App\Models\User;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        $users = $this->userModel->findAll();
        $data = [
            'title' => 'Users',
            'heading' => 'Users Management',
            'breadcrumb' => 'Users',
            'users' => $users,
        ];
        return view('users/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add User',
            'heading' => 'Add New User',
            'breadcrumb' => 'Add User',
            'roles' => ['admin' => 'Administrator', 'manager' => 'Manager', 'staff' => 'Staff'],
        ];
        return view('users/create', $data);
    }

    public function store()
    {
        $formData = [
            'name' => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'role' => $this->request->getPost('role'),
            'password' => $this->request->getPost('password'),
        ];

        if ($this->userModel->insert($formData)) {
            log_activity('User created: ' . $formData['name'] . ' by :' . session('username'));
            return redirect()->to(route_to('users'))->with('success', 'User added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User not found");
        }

        $data = [
            'title' => 'Edit User',
            'heading' => 'Edit User',
            'breadcrumb' => 'Edit User',
            'user' => $user,
            'roles' => ['admin' => 'Administrator', 'manager' => 'Manager', 'staff' => 'Staff'],
        ];
        return view('users/edit', $data);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User not found");
        }

        $formData = [
            'name' => $this->request->getPost('name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
            'role' => $this->request->getPost('role'),
        ];

        // Only update password if provided
        if (!empty($this->request->getPost('password'))) {
            $formData['password'] = $this->request->getPost('password');
        }

        if ($this->userModel->update($id, $formData)) {
            log_activity('User updated: ' . $formData['name'] . ' by :' . session('username'));
            return redirect()->to(route_to('users'))->with('success', 'User updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->userModel->errors());
        }
    }

    public function delete($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User not found");
        }

        if ($this->userModel->delete($id)) {
            return redirect()->to(route_to('users'))->with('success', 'User deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete user');
        }
    }
}
