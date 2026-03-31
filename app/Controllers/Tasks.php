<?php

namespace App\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Greenhouse;

class Tasks extends BaseController
{
    protected $taskModel;
    protected $userModel;
    protected $greenhouseModel;

    public function __construct()
    {
        $this->taskModel = new Task();
        $this->userModel = new User();
        $this->greenhouseModel = new Greenhouse();
    }

    public function index()
    {
        $tasks = $this->taskModel->findAll();

        foreach ($tasks as &$task) {
            $task['assigned_to_name'] = $this->userModel->find($task['assigned_to'])['name'] ?? 'Unassigned';
            $task['greenhouse_name'] = $this->greenhouseModel->find($task['greenhouse_id'])['name'] ?? 'N/A';
        }

        $data = [
            'title' => 'Tasks',
            'heading' => 'Tasks Management',
            'breadcrumb' => 'Tasks',
            'tasks' => $tasks,
        ];
        return view('tasks/index', $data);
    }

    public function create()
    {
        $users = $this->userModel->where('role !=', 'admin')->findAll();
        $greenhouses = $this->greenhouseModel->findAll();
        $data = [
            'title' => 'Add Task',
            'heading' => 'Add New Task',
            'breadcrumb' => 'Add Task',
            'users' => $users,
            'greenhouses' => $greenhouses,
            'statuses' => ['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
        ];
        return view('tasks/create', $data);
    }

    public function store()
    {
        $formData = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'greenhouse_id' => $this->request->getPost('greenhouse_id'),
            'status' => $this->request->getPost('status'),
            'due_date' => $this->request->getPost('due_date'),
        ];

        if ($this->taskModel->insert($formData)) {
            log_activity('Task created: ' . $formData['title'] . ' by :' . session('username'));
            return redirect()->to(route_to('tasks'))->with('success', 'Task added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->taskModel->errors());
        }
    }

    public function edit($id)
    {
        $task = $this->taskModel->find($id);
        if (!$task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task not found");
        }

        $users = $this->userModel->where('role !=', 'admin')->findAll();
        $greenhouses = $this->greenhouseModel->findAll();
        $data = [
            'title' => 'Edit Task',
            'heading' => 'Edit Task',
            'task' => $task,
            'users' => $users,
            'greenhouses' => $greenhouses,
            'statuses' => ['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
        ];
        return view('tasks/edit', $data);
    }

    public function update($id)
    {
        $task = $this->taskModel->find($id);
        if (!$task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task not found");
        }

        $formData = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'greenhouse_id' => $this->request->getPost('greenhouse_id'),
            'status' => $this->request->getPost('status'),
            'due_date' => $this->request->getPost('due_date')
        ];

        log_message('debug', 'Updating task ID: ' . $id . ' | Data: ' . print_r($formData, true));

        if ($this->taskModel->update($id, $formData)) {
            log_activity('Task updated: ' . $formData['title'] . ' by :' . session('username'));
            return redirect()->to(route_to('tasks'))->with('success', 'Task updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->taskModel->errors());
        }
    }

    public function delete($id)
    {
        $task = $this->taskModel->find($id);
        if (!$task) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Task not found");
        }

        if ($this->taskModel->delete($id)) {
            log_activity('Task deleted: ' . $task['title'] . ' by :' . session('username'));
            return redirect()->to(route_to('tasks'))->with('success', 'Task deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete task');
        }
    }
}
