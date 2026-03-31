<?php

namespace App\Controllers;

use App\Models\Greenhouse;
use App\Models\User;
use App\Models\Crop;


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
            log_activity('Greenhouse created: ' . $formData['name'] . ' by :' . session('username'));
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
            log_activity('Greenhouse updated: ' . $formData['name'] . ' by :' . session('username'));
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
            log_activity('Greenhouse deleted: ' . $greenhouse['name'] . ' by :' . session('username'));
            return redirect()->to(route_to('greenhouses'))->with('success', 'Greenhouse deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete greenhouse');
        }
    }

    public function crops($id)
    {
        $cropModel= new Crop();
        $greenhouse = $this->greenhouseModel->find($id);
            $data = [
                'title' => 'Manage Crops',
                'heading' => 'Manage Crops in Greenhouse',
                'breadcrumb' => 'Greenhouses > Manage Crops',
                'greenhouse' => $greenhouse,
                'crops' => $cropModel->findAll(),
            ];
            return view('greenhouses/manage_crops', $data);
    }

    public function manageCrops($id)
    {
        $greenhouse = $this->greenhouseModel->find($id);
        if (!$greenhouse) throw new \CodeIgniter\Exceptions\PageNotFoundException("Greenhouse not found");

        $greenhouseCrops = db_connect()
            ->table('greenhouse_crops gc')
            ->select('gc.*, c.name as crop_name, c.price_per_seedling')
            ->join('crops c', 'c.crop_id = gc.crop_id')
            ->where('gc.greenhouse_id', $id)
            ->get()->getResultArray();

        return view('greenhouses/crops', [
            'heading'         => 'Manage Crops',
            'greenhouse'      => $greenhouse,
            'crops'           => model('CropModel')->findAll(),
            'greenhouseCrops' => $greenhouseCrops,
        ]);
    }

    public function storeCrops($id)
    {
        $crops = $this->request->getPost('crops');
        if (empty($crops)) {
            return redirect()->back()->with('error', 'Please add at least one crop.');
        }

        $db = db_connect();
        foreach ($crops as $crop) {
            // INSERT ... ON DUPLICATE KEY UPDATE respects the unique index
            $db->query("
            INSERT INTO greenhouse_crops (greenhouse_id, crop_id, quantity, planted_date)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)
        ", [$id, $crop['crop_id'], $crop['quantity'], $crop['planted_date'] ?: null]);
        }

        return redirect()->back()->with('success', 'Crops saved successfully.');
    }

    public function destroyCrop($greenhouseId, $greenhouseCropId)
    {
        db_connect()->table('greenhouse_crops')
            ->where('greenhouse_crop_id', $greenhouseCropId)
            ->where('greenhouse_id', $greenhouseId) // safety check
            ->delete();

        return redirect()->back()->with('success', 'Crop removed from greenhouse.');
    }
}
