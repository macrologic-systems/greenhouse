<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Crop;
use App\Models\Greenhouse;
use App\Models\User;
use CodeIgniter\HTTP\ResponseInterface;

class Crops extends BaseController
{

    protected $greenhouseModel;
    protected $userModel;
    protected $cropModel;

    public function __construct()
    {
        $this->greenhouseModel = new Greenhouse();
        $this->userModel = new User();
        $this->cropModel = new Crop();
    }
    public function index()
    {
        $crops = $this->cropModel->findAll();
        $data = [
            'title' => 'Crops',
            'heading' => 'Crops Management',
            'breadcrumb' => 'Crops',
            'crops' => $crops,
        ];
        return view('crops/index', $data);
    }

    public function create()
    {
        $crop = $this->cropModel->find();
        return view('crops/create', [
            'title'      => 'Create Crop',
            'heading'    => 'Create Crop',
            'breadcrumb' => 'Create Crop',
        ]);
    }
    public function edit($id)
    {
        $crop = $this->cropModel->find($id);
        if (!$crop) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Crop not found");
        }

        return view('crops/edit', [
            'title'      => 'Edit Crop',
            'heading'    => 'Edit Crop',
            'breadcrumb' => 'Edit Crop',
            'crop'       => $crop,
        ]);
    }

    public function store()
    {
        $formData = [
            'crop_name'          => $this->request->getPost('name'),
            'variety'            => $this->request->getPost('variety') ?? null, 
            'description'        => $this->request->getPost('description') ?? null, 
            'price_per_seedling' => $this->request->getPost('price_per_seedling'),
        ];

        if ($this->cropModel->insert($formData)) {
            log_activity('Crop added: ' . $formData['crop_name'] . 'by :' . session('username'));
            return redirect()->to(route_to('crops'))->with('success', 'Crop added successfully');
        }


        return redirect()->back()->withInput()->with('errors', $this->cropModel->errors());
    }

    public function update($id)
    {
        $crop = $this->cropModel->find($id);
        if (!$crop) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Crop not found");
        }

        $formData = [
            'crop_name'          => $this->request->getPost('name'),
            'variety'            => $this->request->getPost('variety') ?? null,
            'description'        => $this->request->getPost('description') ?? null,
            'price_per_seedling' => $this->request->getPost('price_per_seedling'),
        ];

        if ($this->cropModel->update($id, $formData)) {
            log_activity('Crop updated: ' . $formData['crop_name'] . 'by :' . session('username'));
            return redirect()->to(route_to('crops'))->with('success', 'Crop updated successfully');
        }

        return redirect()->back()->withInput()->with('errors', $this->cropModel->errors());
    }
}
