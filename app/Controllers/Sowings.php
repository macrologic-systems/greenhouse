<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;


use App\Models\Sowing;
use App\Models\GerminationBatch;
use App\Models\OrderItem;
use App\Models\Tray;
use App\Models\Crop;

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
            ->select('order_items.*, crops.name as crop_name')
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

    public function store($orderItemId)
    {
        $this->sowingModel->insert([
            'order_item_id' => $orderItemId,
            'tray_id'       => $this->request->getPost('tray_id'),
            'crop_id'       => $this->request->getPost('crop_id'),
            'seeds_sown'    => $this->request->getPost('seeds_sown'),
            'sown_date'     => $this->request->getPost('sown_date'),
            'sown_by'       => session()->get('user_id'),
        ]);


        return redirect()->to(route_to('orders'))->with('success', 'Sowing recorded');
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
        $batchModel->update($batchId, [
            'exited_at'        => date('Y-m-d H:i:s'),
            'germination_rate' => $this->request->getPost('germination_rate'),
            'notes'            => $this->request->getPost('notes'),
        ]);

        return redirect()->to(route_to('orders'))->with('success', 'Batch exited germination chamber');
    }
}