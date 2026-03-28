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
}
