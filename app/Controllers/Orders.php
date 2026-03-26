<?php

namespace App\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Controllers\Auth;

class Orders extends BaseController
{
    protected $orderModel;
    protected $customerModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->customerModel = new Customer();
    }

    public function index()
    {
        $orders = $this->orderModel->findAll();
        
        foreach ($orders as &$order) {
            $customer = $this->customerModel->find($order['customer_id']);
            $order['customer'] = $customer ? $customer['name'] : 'Unknown';
        }
        
        $data = [
            'title' => 'Orders',
            'heading' => 'Orders Management',
            'breadcrumb' => 'Orders',
            'orders' => $orders,
        ];
        return view('orders/index', $data);
    }

    public function create()
    {
        $customers = $this->customerModel->findAll();
        $data = [
            'title' => 'Add Order',
            'heading' => 'Add New Order',
            'breadcrumb' => 'Add Order',
            'customers' => $customers,
            'statuses' => ['pending' => 'Pending', 'paid' => 'Paid', 'cancelled' => 'Cancelled', 'completed' => 'Completed'],
        ];
        return view('orders/create', $data);
    }

    public function store()
    {
        $formData = [
            'customer_id' => $this->request->getPost('customer_id'),
            'total_amount' => $this->request->getPost('total_amount'),
            'status' => $this->request->getPost('status'),
            'created_by' => session()->get('user_id'),
        ];

        if ($this->orderModel->insert($formData)) {
            return redirect()->to(route_to('orders'))->with('success', 'Order added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->orderModel->errors());
        }
    }

    public function edit($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        $customers = $this->customerModel->findAll();
        $data = [
            'title' => 'Edit Order',
            'heading' => 'Edit Order',
            'breadcrumb' => 'Edit Order',
            'order' => $order,
            'customers' => $customers,
            'statuses' => ['pending' => 'Pending', 'paid' => 'Paid', 'cancelled' => 'Cancelled', 'completed' => 'Completed'],
        ];
        return view('orders/edit', $data);
    }

    public function update($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        $formData = [
            'customer_id' => $this->request->getPost('customer_id'),
            'total_amount' => $this->request->getPost('total_amount'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->orderModel->update($id, $formData)) {
            return redirect()->to(route_to('orders'))->with('success', 'Order updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->orderModel->errors());
        }
    }

    public function delete($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        if ($this->orderModel->delete($id)) {
            return redirect()->to(route_to('orders'))->with('success', 'Order deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete order');
        }
    }
}
