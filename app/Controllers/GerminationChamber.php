<?php
// app/Controllers/GerminationChamber.php
namespace App\Controllers;

use App\Models\GerminationBatch;
use App\Models\Greenhouse;
use App\Models\Sowing;
use App\Models\OrderItem;
use App\Models\Order;
use App\Models\ActivityLog;
use App\Models\Tray;

class GerminationChamber extends BaseController
{
    protected $batchModel;
    protected $sowingModel;
    protected $activityLog;
    protected $greenhouseModel;
    protected $trayModel;
    protected $orderItemModel;

    public function __construct()
    {
        $this->batchModel  = new GerminationBatch();
        $this->sowingModel = new Sowing();
        $this->activityLog = new ActivityLog();
        $this->greenhouseModel = new Greenhouse();
        $this->trayModel = new Tray();
        $this->orderItemModel = new OrderItem();
    }

    public function index()
    {
        $orderItemModel = new OrderItem();
        $activeBatches  = $this->batchModel->getActive();
        $pendingSowings = $this->sowingModel->getPendingGermination();
        $readyToSow     = $orderItemModel->getReadyForSowing();

        $overdue = array_filter(
            $activeBatches,
            fn($b) =>
            !empty($b['expected_out']) && strtotime($b['expected_out']) < strtotime('today')
        );

        return view('germination/index', [
            'title'          => 'Germination Chamber',
            'heading'        => 'Germination Chamber',
            'breadcrumb'     => 'Germination Chamber',
            'activeBatches'  => $activeBatches,
            'pendingSowings' => $pendingSowings,
            'readyToSow'     => $readyToSow,
            'overdueCount'   => count($overdue),
            'greenhouses'    => $this->greenhouseModel->findAll(),
            'trays'          => $this->trayModel->findAll(),
        ]);
    }
    public function show($batchId)
    {
        $batch = $this->batchModel->getWithDetails($batchId);
        if (!$batch) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Batch not found");
        }

        return view('germination/show', [
            'title'      => 'Batch #' . $batchId,
            'heading'    => 'Batch Detail',
            'breadcrumb' => 'Batch #' . $batchId,
            'batch'      => $batch,
            'greenhouses' => $this->greenhouseModel->findAll(),
        ]);
    }

    // Enter a pending sowing into the chamber
    public function enter($sowingId)
    {
        $sowing = $this->sowingModel->getWithDetails($sowingId);
        if (!$sowing) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Sowing not found");
        }

        return view('germination/enter', [
            'title'      => 'Enter Chamber',
            'heading'    => 'Enter Germination Chamber',
            'breadcrumb' => 'Enter Chamber',
            'sowing'     => $sowing,
        ]);
    }

    public function storeEntry($sowingId)
    {
        $this->batchModel->insert([
            'sowing_id'     => $sowingId,
            'chamber_label' => $this->request->getPost('chamber_label'),
            'entered_at'    => $this->request->getPost('entered_at'),
            'expected_out'  => $this->request->getPost('expected_out'),
            'notes'         => $this->request->getPost('notes'),
            'created_by'    => session()->get('user_id'),
        ]);

        // Advance order status to germination
        $sowing = $this->sowingModel->find($sowingId);
        if ($sowing) {
            $orderId = (new OrderItem())->getOrderId((int) $sowing['order_item_id']);
            if ($orderId) {
                (new Order())->advanceStatus($orderId, 'germination');
                $this->orderItemModel->update($sowing['order_item_id'], ['status' => 'germination']);
            }
        }

        log_activity("Sowing #{$sowingId} entered germination chamber");

        return redirect()->to(route_to('germination'))->with('success', 'Batch entered into germination chamber');
    }

    // Show exit form for an active batch
    public function exit($batchId)
    {
        $batch = $this->batchModel->getWithDetails($batchId);
        if (!$batch) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Batch not found");
        }
        if ($batch['exited_at']) {
            return redirect()->to(route_to('germination'))->with('error', 'This batch has already exited the chamber.');
        }

        return view('germination/exit', [
            'title'       => 'Exit Chamber',
            'heading'     => 'Exit Germination Chamber',
            'breadcrumb'  => 'Exit Chamber',
            'batch'       => $batch,
            'greenhouses' => $this->greenhouseModel->findAll(),
        ]);
    }

    public function processExit($batchId)
    {
        $batch = $this->batchModel->getWithDetails($batchId);
        if (!$batch) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Batch not found");
        }

        $orderItemModel = new OrderItem();
        $sowingModel    = new Sowing();
        $orderModel     = new Order();

        $db = \Config\Database::connect();
        $db->transStart();

        $batchModel = new GerminationBatch();
        $batchModel->update($batchId, [
            'exited_at'        => date('Y-m-d H:i:s'),
            'germination_rate' => $this->request->getPost('germination_rate'),
            'notes'            => $this->request->getPost('notes'),
        ]);

        $greenhouseId = $this->request->getPost('greenhouse_id');
        if ($greenhouseId) {
            $sowing = $sowingModel->find($batch['sowing_id']);
            if ($sowing) {
                $orderItemModel->update($sowing['order_item_id'], [
                    'greenhouse_id' => $greenhouseId,
                ]);
                $orderId = $orderItemModel->getOrderId((int) $sowing['order_item_id']);
                $orderModel->advanceStatus($orderId, 'greenhouse');

                $orderItemModel->update($sowing['order_item_id'], ['status' => 'greenhouse']);

                $orderId = $orderItemModel->getOrderId((int) $sowing['order_item_id']);
                if ($orderId) {
                    $orderModel->advanceStatus($orderId, 'greenhouse');
                }
                
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Failed to record exit. Please try again.');
        }

        log_activity(
            "Batch #{$batchId} exited germination chamber" .
                ($greenhouseId ? " — assigned to greenhouse #{$greenhouseId}" : '')
        );

        return redirect()->to(route_to('germination'))->with('success', 'Batch exited chamber successfully');
    }
}
