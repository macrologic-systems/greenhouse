<?php

namespace App\Controllers;

use App\Models\Greenhouse;
use App\Models\User;

class Greenhouses extends BaseController
{
    protected $greenhouseModel;
    protected $userModel;

    public function __construct()
    {
        $this->greenhouseModel = new Greenhouse();
        $this->userModel = new User();
    }

    public function index()
    {
        $greenhouses = $this->greenhouseModel->findAll();
        $managers = $this->userModel->where('role', 'manager')->findAll();

        foreach ($greenhouses as &$greenhouse) {
            $greenhouse['manager_name'] = $this->userModel->find($greenhouse['manager_id'])['name'] ?? 'Unassigned';
        }

        $data = [
            'title' => 'Greenhouses',
            'heading' => 'Greenhouses Management',
            'breadcrumb' => 'Greenhouses',
            'greenhouses' => $greenhouses,
        ];
        return view('greenhouses/index', $data);
    }

    public function create()
    {
        $managers = $this->userModel->where('role', 'manager')->findAll();

        $data = [
            'title' => 'Add Greenhouse',
            'heading' => 'Add New Greenhouse',
            'managers' => $managers,
        ];
        return view('greenhouses/create', $data);
    }

    public function store()
    {
        $formData = [
            'name' => $this->request->getPost('name'),
            'location' => $this->request->getPost('location'),
            'size' => $this->request->getPost('size'),
            'manager_id' => $this->request->getPost('manager_id'),
        ];

        if ($this->greenhouseModel->insert($formData)) {
            return redirect()->to(route_to('greenhouses'))->with('success', 'Greenhouse added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->greenhouseModel->errors());
        }
    }

    public function edit($id)
    {
        $greenhouse = $this->greenhouseModel->find($id);
        if (!$greenhouse) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Greenhouse not found");
        }

        $managers = $this->userModel->where('role', 'manager')->findAll();
        $data = [
            'title' => 'Edit Greenhouse',
            'heading' => 'Edit Greenhouse',
            'breadcrumb' => 'Edit Greenhouse',
            'greenhouse' => $greenhouse,
            'managers' => $managers,
        ];
        return view('greenhouses/edit', $data);
    }

    public function update($id)
    {
        $greenhouse = $this->greenhouseModel->find($id);
        if (!$greenhouse) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Greenhouse not found");
        }

        $formData = [
            'name' => $this->request->getPost('name'),
            'location' => $this->request->getPost('location'),
            'size' => $this->request->getPost('size'),
            'manager_id' => $this->request->getPost('manager_id'),
        ];

        if ($this->greenhouseModel->update($id, $formData)) {
            return redirect()->to(route_to('greenhouses'))->with('success', 'Greenhouse updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->greenhouseModel->errors());
        }
    }

    public function delete($id)
    {
        $greenhouse = $this->greenhouseModel->find($id);
        if (!$greenhouse) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Greenhouse not found");
        }

        if ($this->greenhouseModel->delete($id)) {
            return redirect()->to(route_to('greenhouses'))->with('success', 'Greenhouse deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete greenhouse');
        }
    }
}
