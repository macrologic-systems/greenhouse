<?php

namespace App\Controllers;

use App\Models\InventoryItem;

class Inventory extends BaseController
{
    protected $inventoryModel;

    public function __construct()
    {
        $this->inventoryModel = new InventoryItem();
    }

    public function index()
    {
        $items = $this->inventoryModel->findAll();
        $data = [
            'title' => 'Inventory',
            'heading' => 'Inventory Management',
            'breadcrumb' => 'Inventory',
            'items' => $items,
        ];
        return view('inventory/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Inventory Item',
            'heading' => 'Add New Inventory Item',
        ];
        return view('inventory/create', $data);
    }

    public function store()
    {
        $formData = [
            'item_name' => $this->request->getPost('item_name'),
            'category' => $this->request->getPost('category'),
            'current_stock' => $this->request->getPost('current_stock'),
            'reorder_level' => $this->request->getPost('reorder_level'),
            'unit' => $this->request->getPost('unit'),
        ];

        if ($this->inventoryModel->insert($formData)) {
            log_activity('Inventory item created: ' . $formData['item_name'] . ' by :' . session('username'));
            return redirect()->to(route_to('inventory'))->with('success', 'Inventory item added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->inventoryModel->errors());
        }
    }

    public function edit($id)
    {
        $item = $this->inventoryModel->find($id);
        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Item not found");
        }

        $data = [
            'title' => 'Edit Inventory Item',
            'heading' => 'Edit Inventory Item',            'breadcrumb' => 'Edit Item',            'item' => $item,
        ];
        return view('inventory/edit', $data);
    }

    public function update($id)
    {
        $item = $this->inventoryModel->find($id);
        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Item not found");
        }

        $formData = [
            'item_name' => $this->request->getPost('item_name'),
            'category' => $this->request->getPost('category'),
            'current_stock' => $this->request->getPost('current_stock'),
            'reorder_level' => $this->request->getPost('reorder_level'),
            'unit' => $this->request->getPost('unit'),
        ];

        if ($this->inventoryModel->update($id, $formData)) {
            log_activity('Inventory item updated: ' . $formData['item_name'] . ' by :' . session('username'));
            return redirect()->to(route_to('inventory'))->with('success', 'Inventory item updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->inventoryModel->errors());
        }
    }

    public function delete($id)
    {
        $item = $this->inventoryModel->find($id);
        if (!$item) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Item not found");
        }

        if ($this->inventoryModel->delete($id)) {
            log_activity('Inventory item deleted: ' . $item['item_name'] . ' by :' . session('username'));
            return redirect()->to(route_to('inventory'))->with('success', 'Inventory item deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete item');
        }
    }
}
