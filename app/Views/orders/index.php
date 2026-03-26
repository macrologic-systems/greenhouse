<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="mb-0"><?= $heading ?? 'Orders' ?></h3>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?= route_to('orders.create') ?>" class="btn btn-primary">
            <i class="ni ni-fat-add me-2"></i>Add Order
        </a>
    </div>
</div>

<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-sm font-weight-bold">Order ID</th>
                    <th class="text-sm font-weight-bold">Customer</th>
                    <th class="text-sm font-weight-bold">Amount</th>
                    <th class="text-sm font-weight-bold">Status</th>
                    <th class="text-sm font-weight-bold">Date</th>
                    <th class="text-sm font-weight-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($orders)): ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <p class="text-sm font-weight-bold mb-0">#<?= $order['order_id'] ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= esc($order['customer_id']) ?></p>
                            </td>
                            <td>
                                <p class="text-sm font-weight-bold mb-0">KSh <?= number_format($order['total_amount'], 2) ?></p>
                            </td>
                            <td>
                                <?php 
                                    $badgeClass = match($order['status']) {
                                        'pending' => 'bg-gradient-warning',
                                        'paid' => 'bg-gradient-success',
                                        'cancelled' => 'bg-gradient-danger',
                                        'completed' => 'bg-gradient-info',
                                        default => 'bg-gradient-secondary'
                                    };
                                ?>
                                <span class="badge badge-sm <?= $badgeClass ?>"><?= ucfirst($order['status']) ?></span>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= $order['order_date'] ? date('M d, Y', strtotime($order['order_date'])) : '-' ?></p>
                            </td>
                            <td>
                                <a href="<?= route_to('orders.edit', $order['order_id']) ?>" class="btn btn-sm btn-info">Edit</a>
                                <form action="<?= route_to('orders.delete', $order['order_id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <p class="text-muted">No orders found. <a href="<?= route_to('orders.create') ?>">Create one now</a></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
