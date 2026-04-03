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
        $cropModel = new Crop();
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
        if (!$greenhouse) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Greenhouse not found");
        }

        $orderItemModel = new \App\Models\OrderItem();

        $data = [
            'title'           => 'Greenhouse — ' . $greenhouse['name'],
            'heading'         => $greenhouse['name'],
            'breadcrumb'      => 'Manage Crops',
            'greenhouse'      => $greenhouse,
            // Items already assigned to this greenhouse
            'assignedItems'   => $orderItemModel->getByGreenhouse($id),
            // Order items in greenhouse/ready/completed status not yet assigned anywhere
            'unassignedItems' => $orderItemModel->getUnassigned(),
        ];

        return view('greenhouses/crops', $data);
    }

    public function assignOrderItem($greenhouseId)
    {
        $greenhouse = $this->greenhouseModel->find($greenhouseId);
        if (!$greenhouse) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Greenhouse not found");
        }

        $orderItemIds = $this->request->getPost('order_item_ids');

        if (empty($orderItemIds)) {
            return redirect()->back()->with('error', 'Please select at least one crop to assign.');
        }

        $orderItemModel = new \App\Models\OrderItem();

        foreach ($orderItemIds as $itemId) {
            $orderItemModel->update($itemId, ['greenhouse_id' => $greenhouseId]);
        }

        // Advance each affected order's status
        $ordersController = new \App\Controllers\Orders();
        $affectedOrderIds = array_unique(array_column(
            $orderItemModel->select('order_id')->whereIn('order_item_id', $orderItemIds)->findAll(),
            'order_id'
        ));

        foreach ($affectedOrderIds as $orderId) {
            $ordersController->advanceStatus($orderId, 'greenhouse');
        }

        return redirect()->back()->with('success', 'Crops assigned to greenhouse successfully');
    }

    public function unassignOrderItem($greenhouseId, $orderItemId)
    {
        $orderItemModel = new \App\Models\OrderItem();
        $orderItemModel->update($orderItemId, ['greenhouse_id' => null]);

        return redirect()->back()->with('success', 'Crop removed from greenhouse');
    }


    public function show($id)
    {
        $greenhouse = $this->greenhouseModel->find($id);
        if (!$greenhouse) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Greenhouse not found");
        }

        $orderItemModel = new \App\Models\OrderItem();

        // Summary counts
        $assignedItems = $orderItemModel->getByGreenhouse($id);
        $totalSeedlings = array_sum(array_column($assignedItems, 'quantity'));
        $totalCrops     = count(array_unique(array_column($assignedItems, 'crop_id')));
        $totalCustomers = count(array_unique(array_column($assignedItems, 'customer_name')));

        $data = [
            'title'          => $greenhouse['name'],
            'heading'        => $greenhouse['name'],
            'breadcrumb'     => 'View Greenhouse',
            'greenhouse'     => $greenhouse,
            'assignedItems'  => $assignedItems,
            'totalSeedlings' => $totalSeedlings,
            'totalCrops'     => $totalCrops,
            'totalCustomers' => $totalCustomers,
            'manager'        => $greenhouse['manager_id']
                ? $this->userModel->find($greenhouse['manager_id'])
                : null,
        ];

        return view('greenhouses/view', $data);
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

    public function germination()
    {
        $data = [
            'title' => 'Germination',
            'heading' => 'Germination Management',
            'breadcrumb' => 'Germination',
        ];
        return view('greenhouses/germination', $data);
    }
}
