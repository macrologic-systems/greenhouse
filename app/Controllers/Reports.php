<?php

namespace App\Controllers;

use App\Models\Greenhouse;
use App\Models\Order;
use App\Models\InventoryItem;
use App\Models\SeedlingTray;
use App\Models\Task;

class Reports extends BaseController
{
    public function index()
    {
        $greenhouseModel = new Greenhouse();
        $orderModel = new Order();
        $inventoryModel = new InventoryItem();
        $trayModel = new SeedlingTray();
        $taskModel = new Task();

        $data = [
            'title' => 'Reports',
            'heading' => 'Reports & Analytics',
            'breadcrumb' => 'Reports',
            'total_greenhouses' => $greenhouseModel->getTotalCount(),
            'total_orders' => $orderModel->getTotalCount(),
            'pending_orders' => $orderModel->getPendingCount(),
            'total_sales' => $orderModel->getTotalSales(),
            'low_stock_items' => $inventoryModel->getLowStockCount(),
            'total_inventory_items' => $inventoryModel->getTotalCount(),
            'total_seedlings' => $trayModel->getTotalSeedlings(),
            'ready_seedlings' => $trayModel->getReadyCount(),
            'total_tasks' => $taskModel->getTotalCount(),
            'pending_tasks' => $taskModel->getPendingCount(),
            'in_progress_tasks' => $taskModel->getInProgressCount(),
            'status_breakdown' => $trayModel->getStatusCounts(),
            'ready_trays' => $trayModel->getReadyTrays(),
        ];
        return view('reports/index', $data);
    }
}
