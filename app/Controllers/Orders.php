<?php

namespace App\Controllers;

use App\Models\Crop;
use App\Models\Order;
use App\Models\Customer;
use App\Models\OrderItem;
use App\Controllers\Auth;

class Orders extends BaseController
{
    protected $orderModel;
    protected $customerModel;
    protected $cropModel;
    protected $orderItemModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->customerModel = new Customer();
        $this->cropModel = new Crop();
        $this->orderItemModel = new OrderItem();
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
        $crops = $this->cropModel->findAll();
        $data = [
            'title' => 'Add Order',
            'heading' => 'Add New Order',
            'breadcrumb' => 'Add Order',
            'customers' => $customers,
            'crops' => $crops,
            'statuses' => ['pending' => 'Pending', 'paid' => 'Paid', 'cancelled' => 'Cancelled', 'completed' => 'Completed'],
        ];
        return view('orders/create', $data);
    }

    public function store()
    {
        $formData = [
            'customer_id' => $this->request->getPost('customer_id'),
            'total_amount' => $this->request->getPost('total_amount'),
            'status'       => $this->request->getPost('status'),
            'created_by'   => session()->get('user_id'),
        ];

        $items = $this->request->getPost('items'); // array from form

        // Validate at least one item exists
        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Please add at least one crop to the order.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $orderId = $this->orderModel->insert($formData, true); // true = return insert ID

        if ($orderId) {
            $orderItemModel = new OrderItem();
            foreach ($items as $item) {
                $orderItemModel->insert([
                    'order_id'       => $orderId,
                    'crop_id'        => $item['crop_id'],
                    'quantity'       => $item['seedlings'],
                    'price_per_unit' => $item['price'],
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to save order. Please try again.');
        }

        return redirect()->to(route_to('orders'))->with('success', 'Order added successfully');
    }

    public function edit($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        $orderItemModel = new OrderItem();
        $orderItems = $orderItemModel
            ->select('order_items.*, crops.name as crop_name')
            ->join('crops', 'crops.crop_id = order_items.crop_id')
            ->where('order_id', $id)
            ->findAll();

        $customers = $this->customerModel->findAll();
        $crops     = model('CropModel')->findAll(); // pass crops for the selector

        $data = [
            'title'      => 'Edit Order',
            'heading'    => 'Edit Order',
            'breadcrumb' => 'Edit Order',
            'order'      => $order,
            'orderItems' => $orderItems,
            'customers'  => $customers,
            'crops'      => $crops,
            'statuses'   => [
                'pending'   => 'Pending',
                'paid'      => 'Paid',
                'cancelled' => 'Cancelled',
                'completed' => 'Completed',
            ],
        ];

        return view('orders/edit', $data);
    }

    public function update($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        $items = $this->request->getPost('items');

        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Please add at least one crop to the order.');
        }

        $formData = [
            'customer_id'  => $this->request->getPost('customer_id'),
            'total_amount' => $this->request->getPost('total_amount'),
            'status'       => $this->request->getPost('status'),
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        $this->orderModel->update($id, $formData);

        $orderItemModel = new OrderItem();
        // Replace all existing items with the new submitted set
        $orderItemModel->where('order_id', $id)->delete();

        foreach ($items as $item) {
            $orderItemModel->insert([
                'order_id'       => $id,
                'crop_id'        => $item['crop_id'],
                'quantity'       => $item['seedlings'],
                'price_per_unit' => $item['price'],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to update order. Please try again.');
        }

        return redirect()->to(route_to('orders'))->with('success', 'Order updated successfully');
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
