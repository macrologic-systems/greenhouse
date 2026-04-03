<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>



<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6><?= $heading ?? 'Orders' ?></h6>
        <div class="col-md-4 text-end">
            <a href="<?= route_to('orders.create') ?>" class="btn btn-primary">
                <i class="ni ni-fat-add me-2"></i>Add Order
            </a>
        </div>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Order ID</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Customer</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Amount</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Date</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>
                                    <p class="text-xs font-weight-bold ps-3">#<?= $order['order_id'] ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-xs text-secondary"><?= esc($order['customer']) ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-xs font-weight-bold ">KSh <?= number_format($order['total_amount'], 2) ?></p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <?php
                                    $badgeClass = match ($order['status']) {
                                        'pending' => 'bg-gradient-warning',
                                        'paid' => 'bg-gradient-success',
                                        'cancelled' => 'bg-gradient-danger',
                                        'completed' => 'bg-gradient-info',
                                        default => 'bg-gradient-secondary'
                                    };
                                    ?>
                                    <span class="badge badge-sm <?= $badgeClass ?>"><?= ucfirst($order['status']) ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-xs text-secondary "><?= $order['order_date'] ? date('M d, Y', strtotime($order['order_date'])) : '-' ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="<?= route_to('orders.lpo.create', $order['order_id']) ?>" class="btn btn-xs btn-success">LPO</a>
                                    <a href="<?= route_to('orders.show', $order['order_id']) ?>" class="btn btn-xs btn-success">View</a>


                                    <a href="<?= route_to('orders.edit', $order['order_id']) ?>" class="btn btn-xs btn-info">Edit</a>
                                    <form action="<?= route_to('orders.delete', $order['order_id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="align-middle text-center">
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted">No orders found. <a href="<?= route_to('orders.create') ?>">Create one now</a></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>



</div>

<?= $this->endSection() ?>