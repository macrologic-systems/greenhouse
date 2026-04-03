<?php

namespace App\Controllers;

use App\Models\Crop;
use App\Models\Greenhouse;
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
    protected $greenhouseModel;

    public function __construct()
    {
        $this->orderModel = new Order();
        $this->customerModel = new Customer();
        $this->cropModel = new Crop();
        $this->orderItemModel = new OrderItem();
        $this->greenhouseModel = new Greenhouse();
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

    // A shared method or constant you can reuse across Orders, Sowings controllers
    public static function statuses(): array
    {
        return [
            'pending'        => 'Pending',
            'paid'           => 'Paid',
            'seeds_procured' => 'Seeds Procured',
            'sowing'         => 'Sowing',
            'germination'    => 'In Germination',
            'greenhouse'     => 'In Greenhouse',
            'ready'          => 'Ready for Delivery',
            'completed'      => 'Completed',
            'cancelled'      => 'Cancelled',
        ];
    }

    public function advanceStatus(int $orderId, string $status): void
    {
        $this->orderModel->update($orderId, ['status' => $status]);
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
            'statuses' => Orders::statuses(),
        ];
        return view('orders/create', $data);
    }

    public function store()
    {
        $request = service('request');

        // log_message('debug', 'Received order store request: ' . json_encode($request->getPost()));

        $customerId   = $request->getPost('customer_id');
        $status       = $request->getPost('status');
        $postedItems  = $request->getPost('items');   // array
        $totalAmount  = 0;

        // Ensure at least one item exists
        if (empty($postedItems) || !is_array($postedItems)) {
            return redirect()->back()->withInput()->with('error', 'Please add at least one crop to the order.');
        }

        // Validate items structure and compute server-side total
        $cleanItems = [];

        foreach ($postedItems as $item) {
            if (
                empty($item['crop_id']) ||
                empty($item['seedlings']) ||
                empty($item['price'])
            ) {
                return redirect()->back()->withInput()->with('error', 'Invalid order item detected.');
            }

            $cropId    = (int)$item['crop_id'];
            $qty       = (int)$item['seedlings'];
            $unitPrice = (float)$item['price'];

            if ($qty <= 0 || $unitPrice < 0) {
                return redirect()->back()->withInput()->with('error', 'Quantity or price is invalid.');
            }

            $subtotal = $qty * $unitPrice;
            $totalAmount += $subtotal;

            $cleanItems[] = [
                'crop_id'        => $cropId,
                'quantity'       => $qty,
                'price_per_unit' => $unitPrice,
            ];
        }

        $db = db_connect();
        $db->transBegin();

        try {

            $formData = [
                'customer_id'  => $customerId,
                'total_amount' => $totalAmount,
                'status'       => $status,
                'created_by'   => session()->get('user_id'),
            ];
            // --- Insert Order ---
            $orderId = $this->orderModel->insert($formData, true);

            if (!$orderId) {
                dd(
                    'ORDER INSERT FAILED',
                    $this->orderModel->errors(),
                    $db->error(),
                    $formData
                );
            }


            $orderItemModel = new OrderItem();

            foreach ($cleanItems as $row) {
                $row['order_id'] = $orderId;

                if (!$orderItemModel->insert($row)) {
                    throw new \Exception("Failed to insert order item");
                }
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Order save failed: ' . $e->getMessage());

            return redirect()->back()->withInput()->with('error', 'Failed to save order. Please try again.');
        }

        log_activity('Order created: ID ' . $orderId . ' by: ' . session('username'));
        return redirect()->to(route_to('orders'))->with('success', 'Order created successfully.');
    }

    public function edit($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        $orderItemModel = new OrderItem();
        $orderItems = $orderItemModel
            ->select('order_items.*, crops.crop_name as crop_name')
            ->join('crops', 'crops.crop_id = order_items.crop_id')
            ->where('order_id', $id)
            ->findAll();

        $customers = $this->customerModel->findAll();
        $crops     = $this->cropModel->findAll(); // pass crops for the selector

        $data = [
            'title'      => 'Edit Order',
            'heading'    => 'Edit Order',
            'breadcrumb' => 'Edit Order',
            'order'      => $order,
            'orderItems' => $orderItems,
            'customers'  => $customers,
            'crops'      => $crops,
            'statuses' => Orders::statuses(),
        ];

        return view('orders/edit', $data);
    }

    public function show($id)
    {
        $order = $this->orderModel->find($id);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        $orderItems = $this->orderItemModel
            ->select('order_items.*, crops.crop_name, greenhouses.name as greenhouse_name')
            ->join('crops',       'crops.crop_id = order_items.crop_id')
            ->join('greenhouses', 'greenhouses.greenhouse_id = order_items.greenhouse_id', 'left')
            ->where('order_items.order_id', $id)
            ->findAll();

        $customer = $this->customerModel->find($order['customer_id']);

        $data = [
            'title'      => 'Order #' . $id,
            'heading'    => 'Order #' . $id,
            'breadcrumb' => 'Order Detail',
            'order'      => $order,
            'orderItems' => $orderItems,
            'customer'   => $customer,
            'trays'       => (new \App\Models\Tray())->findAll(),
            'greenhouses' => $this->greenhouseModel->findAll(),
            'statuses'   => Orders::statuses(),
        ];

        return view('orders/view', $data);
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

        log_activity('Order updated: ID ' . $id . ' by: ' . session('username'));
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

    public function createLpo($orderId)
    {
        $order = $this->orderModel->find($orderId);
        if (!$order) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order not found");
        }

        $lpoModel = new \App\Models\Lpo();
        $data = [
            'title'      => 'Raise LPO',
            'heading'    => 'Raise LPO for Order #' . $orderId,
            'breadcrumb' => 'LPO',
            'order'      => $order,
            'orderItems' => $this->orderItemModel
                ->select('order_items.*, crops.crop_name as crop_name')
                ->join('crops', 'crops.crop_id = order_items.crop_id')
                ->where('order_id', $orderId)
                ->findAll(),
        ];

        return view('orders/lpo_create', $data);
    }
    public function storeLpo($orderId)
    {
        $items = $this->request->getPost('items');

        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Please add at least one item to the LPO.');
        }

        // Calculate total from items
        $total = array_reduce(
            $items,
            fn($carry, $item) =>
            $carry + ($item['quantity'] * $item['unit_cost']),
            0
        );

        $db = \Config\Database::connect();
        $db->transStart();

        $lpoModel  = new \App\Models\Lpo();
        $lpoItemModel = new \App\Models\LpoItem();

        $lpoId = $lpoModel->insert([
            'order_id'    => $orderId,
            'lpo_number'  => $this->request->getPost('lpo_number'),
            'type'        => $this->request->getPost('type'),
            'supplier'    => $this->request->getPost('supplier'),
            'amount'      => $total,
            'status'      => 'draft',
            'issued_date' => $this->request->getPost('issued_date'),
            'created_by'  => session()->get('user_id'),
        ], true);

        foreach ($items as $item) {
            $lpoItemModel->insert([
                'lpo_id'    => $lpoId,
                'crop_id'   => $item['crop_id'],
                'quantity'  => $item['quantity'],
                'unit_cost' => $item['unit_cost'],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to save LPO. Please try again.');
        }

        log_activity('LPO raised: ID ' . $lpoId . ' for Order ID ' . $orderId . ' by: ' . session('username'));
        return redirect()->to(route_to('orders'))->with('success', 'LPO raised successfully');
    }

    public function editLpo($lpoId)
    {
        $lpoModel     = new \App\Models\Lpo();
        $lpoItemModel = new \App\Models\LpoItem();

        $lpo = $lpoModel->find($lpoId);
        if (!$lpo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("LPO not found");
        }

        return view('orders/lpo_edit', [
            'title'      => 'Edit LPO',
            'heading'    => 'Edit LPO #' . $lpo['lpo_number'],
            'breadcrumb' => 'Edit LPO',
            'lpo'        => $lpo,
            'lpoItems'   => $lpoItemModel->getByLpo($lpoId),
            'crops'      => $this->cropModel->findAll(),
        ]);
    }

    public function updateLpo($lpoId)
    {
        $lpoModel     = new \App\Models\Lpo();
        $lpoItemModel = new \App\Models\LpoItem();

        $lpo = $lpoModel->find($lpoId);
        if (!$lpo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("LPO not found");
        }

        $items = $this->request->getPost('items');

        if (empty($items)) {
            return redirect()->back()->withInput()->with('error', 'Please add at least one item to the LPO.');
        }

        $total = array_reduce(
            $items,
            fn($carry, $item) =>
            $carry + ($item['quantity'] * $item['unit_cost']),
            0
        );

        $db = \Config\Database::connect();
        $db->transStart();

        $lpoModel->update($lpoId, [
            'lpo_number'  => $this->request->getPost('lpo_number'),
            'type'        => $this->request->getPost('type'),
            'supplier'    => $this->request->getPost('supplier'),
            'amount'      => $total,
            'status'      => $this->request->getPost('status'),
            'issued_date' => $this->request->getPost('issued_date'),
        ]);

        // Replace items
        $lpoItemModel->where('lpo_id', $lpoId)->delete();

        foreach ($items as $item) {
            $lpoItemModel->insert([
                'lpo_id'    => $lpoId,
                'crop_id'   => $item['crop_id'],
                'quantity'  => $item['quantity'],
                'unit_cost' => $item['unit_cost'],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to update LPO. Please try again.');
        }

        log_activity('LPO updated: ID ' . $lpoId . ' for Order ID ' . $lpo['order_id'] . ' by: ' . session('username'));
        return redirect()->to(route_to('orders'))->with('success', 'LPO updated successfully');
    }

    public function assignGreenhouse()
    {
        $orderItemId  = $this->request->getPost('order_item_id');
        $greenhouseId = $this->request->getPost('greenhouse_id');
        $redirectTo   = $this->request->getPost('redirect_to') ?? route_to('orders');

        if (!$orderItemId || !$greenhouseId) {
            return redirect()->back()->with('error', 'Invalid assignment request.');
        }

        $this->orderItemModel->update($orderItemId, ['greenhouse_id' => $greenhouseId]);

        $orderId = $this->orderItemModel->getOrderId((int) $orderItemId);
        if ($orderId) {
            $this->advanceStatus($orderId, 'greenhouse');
        }

        log_activity("Order item #{$orderItemId} assigned to greenhouse #{$greenhouseId}");

        return redirect()->to($redirectTo)->with('success', 'Crop assigned to greenhouse successfully');
    }
}
