<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;


use App\Models\Sowing;
use App\Models\GerminationBatch;
use App\Models\OrderItem;
use App\Models\Tray;
use App\Models\Crop;
use App\Models\Order;


class Sowings extends BaseController
{
    protected $sowingModel;
    protected $trayModel;

    public function __construct()
    {
        $this->sowingModel = new Sowing();
        $this->trayModel   = new Tray();
    }

    // Show sowing form for a given order item
    public function create($orderItemId)
    {
        $orderItemModel = new OrderItem();
        $orderItem = $orderItemModel
            ->select('order_items.*, crops.crop_name as crop_name')
            ->join('crops', 'crops.crop_id = order_items.crop_id')
            ->where('order_item_id', $orderItemId)
            ->first();

        if (!$orderItem) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Order item not found");
        }

        return view('sowings/create', [
            'title'      => 'Record Sowing',
            'heading'    => 'Sow: ' . $orderItem['crop_name'],
            'breadcrumb' => 'Sowing',
            'orderItem'  => $orderItem,
            'trays'      => $this->trayModel->findAll(),
        ]);
    }

    public function storeFromChamber($orderItemId)
{
    $this->sowingModel->insert([
        'order_item_id' => $orderItemId,
        'tray_id'       => $this->request->getPost('tray_id'),
        'crop_id'       => $this->request->getPost('crop_id'),
        'seeds_sown'    => $this->request->getPost('seeds_sown'),
        'sown_date'     => $this->request->getPost('sown_date'),
        'sown_by'       => session()->get('user_id'),
    ]);

    $orderModel = new Order();
    $orderItemModel = new OrderItem();
    $orderId    = (new OrderItem())->getOrderId((int) $orderItemId);
    if ($orderId) {
        // $orderModel->advanceStatus($orderId, 'sowing');
        $orderItemModel->update($orderItemId, ['status' => 'sowing']);
    }

    log_activity("Sowing recorded for order item #{$orderItemId}");

    return redirect()->to(route_to('germination.index'))->with('success', 'Sowing recorded');
}

    // Move a sowing batch into the germination chamber
    public function enterChamber($sowingId)
    {
        $sowing = $this->sowingModel->find($sowingId);
        if (!$sowing) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Sowing not found");
        }

        return view('sowings/germination', [
            'title'      => 'Enter Germination Chamber',
            'heading'    => 'Germination Chamber Entry',
            'breadcrumb' => 'Germination',
            'sowing'     => $sowing,
        ]);
    }

    public function storeGermination($sowingId)
    {
        $batchModel = new GerminationBatch();

        $batchModel->insert([
            'sowing_id'     => $sowingId,
            'chamber_label' => $this->request->getPost('chamber_label'),
            'entered_at'    => $this->request->getPost('entered_at'),
            'expected_out'  => $this->request->getPost('expected_out'),
            'notes'         => $this->request->getPost('notes'),
            'created_by'    => session()->get('user_id'),
        ]);

        return redirect()->to(route_to('orders'))->with('success', 'Batch entered into germination chamber');
    }

    // Record batch exit + germination rate
    public function exitChamber($batchId)
    {
        $batchModel = new GerminationBatch();
        $batch      = $batchModel->getWithDetails($batchId);

        if (!$batch) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Batch not found");
        }

        return view('sowings/germination_exit', [
            'title'       => 'Exit Germination Chamber',
            'heading'     => 'Exit Germination Chamber',
            'breadcrumb'  => 'Exit Chamber',
            'batch'       => $batch,
            'greenhouses' => model('GreenhouseModel')->findAll(),
        ]);
    }

    public function processExitChamber($batchId)
    {
        $batchModel     = new GerminationBatch();
        $orderItemModel = new OrderItem();
        $sowingModel    = new Sowing();
        $orderModel     = new Order();

        $batch = $batchModel->getWithDetails($batchId);
        if (!$batch) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Batch not found");
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Record exit
        $batchModel->update($batchId, [
            'exited_at'        => date('Y-m-d H:i:s'),
            'germination_rate' => $this->request->getPost('germination_rate'),
            'notes'            => $this->request->getPost('notes'),
        ]);

        // Optionally assign to greenhouse
        $greenhouseId = $this->request->getPost('greenhouse_id');
        if ($greenhouseId) {
            $sowing = $sowingModel->find($batch['sowing_id']);
            if ($sowing) {
                $orderItemModel->update($sowing['order_item_id'], [
                    'greenhouse_id' => $greenhouseId,
                ]);

                $orderId = $orderItemModel->getOrderId((int) $sowing['order_item_id']);
                if ($orderId) {
                    $order = $orderModel->find($orderId);
                    $statusOrder = [
                        'pending',
                        'paid',
                        'seeds_procured',
                        'sowing',
                        'germination',
                        'greenhouse',
                        'ready',
                        'completed',
                    ];
                    $currentPos = array_search($order['status'], $statusOrder);
                    $newPos     = array_search('greenhouse', $statusOrder);

                    if ($newPos === $currentPos + 1) {
                        $orderModel->update($orderId, ['status' => 'greenhouse']);
                    }
                }
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to record exit. Please try again.');
        }

        log_activity("Batch #{$batchId} exited germination chamber" . ($greenhouseId ? " and assigned to greenhouse #{$greenhouseId}" : ''), session()->get('user_id'));

        return redirect()->to(route_to('sowings'))->with('success', 'Batch exited germination chamber successfully');
    }
}
