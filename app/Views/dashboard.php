<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<!-- Dashboard Header and Top Metrics -->
<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="mb-3">Total Seedlings:</h6>
                <h3 class="font-weight-bolder">
                    <?= number_format($total_seedlings ?? 0) ?>
                    <span class="text-muted font-weight-normal text-sm">Trays</span>
                </h3>
                <p class="text-xs text-muted mt-2">
                    <span class="badge bg-success">Ready: <?= number_format($ready_seedlings ?? 0) ?></span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="mb-3">Total Sales (YTD):</h6>
                <h3 class="font-weight-bolder">
                    KSh <span class="font-weight-bolder"><?= number_format($total_sales ?? 0, 2) ?></span>
                </h3>
                <p class="text-xs text-muted mt-2">
                    <span class="badge bg-info">Orders: <?= $total_orders ?? 0 ?></span>
                    <span class="badge bg-warning">Pending: <?= $pending_orders ?? 0 ?></span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <h6 class="mb-3">Inventory Status:</h6>
                <h3 class="font-weight-bolder">
                    <?= $total_inventory_items ?? 0 ?>
                    <span class="text-muted font-weight-normal text-sm">Items</span>
                </h3>
                <p class="text-xs text-muted mt-2">
                    <span class="badge bg-danger">Low Stock: <?= $low_stock_items ?? 0 ?></span>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Middle Row - 3 Sections -->
<div class="row">
    <!-- Greenhouse Count -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Greenhouses</h6>
            </div>
            <div class="card-body p-3">
                <div class="text-center py-3">
                    <h3 class="font-weight-bolder"><?= $total_greenhouses ?? 0 ?></h3>
                    <p class="text-muted mb-0">Total Active Greenhouses</p>
                </div>
                <a href="<?= route_to('greenhouses') ?>" class="btn btn-sm btn-primary w-100">Manage</a>
            </div>
        </div>
    </div>

    <!-- Task Status -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Task Status</h6>
            </div>
            <div class="card-body p-3">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2">
                        <span class="text-sm font-weight-bold">Total Tasks:</span>
                        <span class="badge badge-sm bg-secondary"><?= $total_tasks ?? 0 ?></span>
                    </li>
                    <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2">
                        <span class="text-sm font-weight-bold">Pending:</span>
                        <span class="badge badge-sm bg-gradient-warning"><?= $pending_tasks ?? 0 ?></span>
                    </li>
                    <li class="list-group-item border-0 d-flex justify-content-between ps-0">
                        <span class="text-sm font-weight-bold">In Progress:</span>
                        <span class="badge badge-sm bg-gradient-info"><?= $in_progress_tasks ?? 0 ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Low Stock Alert</h6>
            </div>
            <div class="card-body p-3">
                <?php if (!empty($low_stock_items_list)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($low_stock_items_list, 0, 4) as $item): ?>
                            <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2">
                                <span class="text-sm"><?= $item['item_name'] ?></span>
                                <span class="badge badge-sm bg-danger"><?= $item['current_stock'] ?> <?= $item['unit'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= route_to('inventory') ?>" class="btn btn-sm btn-outline-danger w-100 mt-2">View All</a>
                <?php else: ?>
                    <p class="text-center text-muted py-3">All inventory items are well stocked</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row - Recent Orders and Tasks -->
<div class="row">
    <!-- Recent Orders -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Recent Orders</h6>
            </div>
            <div class="card-body p-3">
                <?php if (!empty($recent_orders)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recent_orders as $order): ?>
                            <div class="list-group-item border-0 d-flex justify-content-between align-items-center px-0 py-3">
                                <div class="d-flex flex-column">
                                    <span class="text-sm font-weight-bold">#<?= $order['order_id'] ?> <?= $order['customer_name'] ?></span>
                                    <p class="text-xs text-muted mb-0"><?= date('M d, Y', strtotime($order['order_date'])) ?></p>
                                    <span class="text-sm font-weight-bold">KSh <?= number_format($order['total_amount'], 2) ?></span>
                                </div>
                                <span class="badge badge-sm bg-<?= 
                                    $order['status'] === 'completed' ? 'success' : 
                                    ($order['status'] === 'pending' ? 'warning' : 
                                    ($order['status'] === 'paid' ? 'info' : 'danger')) 
                                ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-2">
                        <a href="<?= route_to('orders') ?>" class="btn btn-sm btn-outline-primary w-100">View All Orders</a>
                    </div>
                <?php else: ?>
                    <p class="text-center text-muted py-4">No orders yet</p>
                    <a href="<?= route_to('orders.create') ?>" class="btn btn-sm btn-primary w-100">Create Order</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Tasks -->
    <div class="col-lg-6 mb-4">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Recent Tasks</h6>
            </div>
            <div class="card-body p-3">
                <?php if (!empty($recent_tasks)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($recent_tasks, 0, 5) as $task): ?>
                            <li class="list-group-item border-0 d-flex ps-0 mb-2">
                                <div class="d-flex flex-column flex-grow-1">
                                    <span class="text-sm font-weight-bold"><?= $task['title'] ?></span>
                                    <p class="text-xs text-muted mb-0">
                                        Assigned to: <?= $task['assigned_name'] ?? 'Unassigned' ?> | 
                                        <span class="badge badge-xs bg-<?= 
                                            $task['status'] === 'completed' ? 'success' : 
                                            ($task['status'] === 'in_progress' ? 'info' : 
                                            ($task['status'] === 'pending' ? 'warning' : 'secondary')) 
                                        ?>">
                                            <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                                        </span>
                                    </p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="mt-2">
                        <a href="<?= route_to('tasks') ?>" class="btn btn-sm btn-outline-primary w-100">View All Tasks</a>
                    </div>
                <?php else: ?>
                    <p class="text-center text-muted py-4">No tasks created yet</p>
                    <a href="<?= route_to('tasks.create') ?>" class="btn btn-sm btn-primary w-100">Create Task</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
