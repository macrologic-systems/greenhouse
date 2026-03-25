<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Greenhouse;
use App\Models\Order;
use App\Models\InventoryItem;
use App\Models\SeedlingTray;
use App\Models\Task;

class Dashboard extends BaseController
{
    public function index()
    {
        $greenhouseModel = new Greenhouse();
        $orderModel = new Order();
        $inventoryModel = new InventoryItem();
        $trayModel = new SeedlingTray();
        $taskModel = new Task();

        $data = [
            'title' => 'Dashboard',
            'heading' => 'Dashboard',
            'breadcrumb' => 'Dashboard',
            'total_greenhouses' => $greenhouseModel->getTotalCount(),
            'total_orders' => $orderModel->getTotalCount(),
            'pending_orders' => $orderModel->getPendingCount(),
            'total_sales' => $orderModel->getTotalSales(),
            'low_stock_items' => $inventoryModel->getLowStockCount(),
            'low_stock_items_list' => $inventoryModel->getLowStockItems(),
            'total_inventory_items' => $inventoryModel->getTotalCount(),
            'total_seedlings' => $trayModel->getTotalSeedlings(),
            'ready_seedlings' => $trayModel->getReadyCount(),
            'total_tasks' => $taskModel->getTotalCount(),
            'pending_tasks' => $taskModel->getPendingCount(),
            'in_progress_tasks' => $taskModel->getInProgressCount(),
            'recent_orders' => $orderModel->getRecentOrders(5),
            'recent_tasks' => $taskModel->getRecentTasks(5),
        ];

        return view('dashboard', $data);
    }
}

