<?php

namespace App\Controllers;

use App\Models\Customer;

class Customers extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new Customer();
    }

    public function index()
    {
        $customers = $this->customerModel->findAll();
        $data = [
            'title' => 'Customers',
            'heading' => 'Customers Management',
            'breadcrumb' => 'Customers',
            'customers' => $customers,
        ];
        return view('customers/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Customer',
            'heading' => 'Add New Customer',
            'breadcrumb' => 'Add Customer',
        ];
        return view('customers/create', $data);
    }

    public function store()
    {
        $formData = [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'location' => $this->request->getPost('location'),
        ];

        if ($this->customerModel->insert($formData)) {
            // $sms = new Notifications();
            // $sms->sendSMS($formData['phone'], "Hello " . $formData['name'] . ", welcome to our greenhouse management system!");

            log_activity('Customer created: ' . $formData['name'] . ' by :' . session('username'));
            return redirect()->to(route_to('customers'))->with('success', 'Customer added successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->customerModel->errors());
        }
    }

    public function edit($id)
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Customer not found");
        }

        $data = [
            'title' => 'Edit Customer',
            'heading' => 'Edit Customer',
            'breadcrumb' => 'Edit Customer',
            'customer' => $customer,
        ];
        return view('customers/edit', $data);
    }

    public function update($id)
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Customer not found");
        }

        $formData = [
            'name' => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
            'email' => $this->request->getPost('email'),
            'location' => $this->request->getPost('location'),
        ];

        if ($this->customerModel->update($id, $formData)) {

            log_activity('Customer updated: ' . $formData['name'] . ' by :' . session('username'));
            return redirect()->to(route_to('customers'))->with('success', 'Customer updated successfully');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->customerModel->errors());
        }
    }

    public function delete($id)
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Customer not found");
        }

        if ($this->customerModel->delete($id)) {
            log_activity('Customer deleted: ' . $customer['name'] . ' by :' . session('username'));
            return redirect()->to(route_to('customers'))->with('success', 'Customer deleted successfully');
        } else {
            return redirect()->back()->with('error', 'Failed to delete customer');
        }
    }
}
