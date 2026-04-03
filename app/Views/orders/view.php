<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Order #<?= $order['order_id'] ?></h5>
            <small class="text-muted">
                <?= date('d M Y', strtotime($order['order_date'])) ?>
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= route_to('orders.edit', $order['order_id']) ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="<?= route_to('orders') ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>
</div>

<!-- Summary -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h5 class="mb-1"><?= esc($customer['name'] ?? '—') ?></h5>
                <p class="text-muted text-sm mb-0">Customer</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h5 class="mb-1">KSh <?= number_format($order['total_amount'], 2) ?></h5>
                <p class="text-muted text-sm mb-0">Total Amount</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <?php
                use App\Controllers\Orders;
                $statusMap = [
                    'pending'        => 'bg-secondary',
                    'paid'           => 'bg-info',
                    'seeds_procured' => 'bg-primary',
                    'sowing'         => 'bg-warning text-dark',
                    'germination'    => 'bg-warning text-dark',
                    'greenhouse'     => 'bg-success',
                    'ready'          => 'bg-success',
                    'completed'      => 'bg-dark',
                    'cancelled'      => 'bg-danger',
                ];
                $statuses = Orders::statuses();
                ?>
                <h5 class="mb-1">
                    <span class="badge <?= $statusMap[$order['status']] ?? 'bg-secondary' ?>">
                        <?= $statuses[$order['status']] ?? $order['status'] ?>
                    </span>
                </h5>
                <p class="text-muted text-sm mb-0">Status</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h5 class="mb-1"><?= count($orderItems) ?></h5>
                <p class="text-muted text-sm mb-0">Crop Types</p>
            </div>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="card">
    <div class="card-header pb-0 p-3">
        <h6 class="mb-0">Order Items</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Crop</th>
                        <th>Seedlings</th>
                        <th>Price/Unit (KSh)</th>
                        <th>Subtotal (KSh)</th>
                        <th>Item Status</th>
                        <th>Greenhouse</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $itemStatusMap = [
                        'pending'     => ['label' => 'Pending',     'class' => 'bg-secondary'],
                        'sowing'      => ['label' => 'Sowing',       'class' => 'bg-warning text-dark'],
                        'germination' => ['label' => 'Germination',  'class' => 'bg-info'],
                        'greenhouse'  => ['label' => 'Greenhouse',   'class' => 'bg-success'],
                        'ready'       => ['label' => 'Ready',        'class' => 'bg-success'],
                        'completed'   => ['label' => 'Completed',    'class' => 'bg-dark'],
                    ];
                    ?>
                    <?php foreach ($orderItems as $i => $item): ?>
                        <tr>
                            <td class="ps-3"><?= $i + 1 ?></td>
                            <td class="fw-semibold"><?= esc($item['crop_name']) ?></td>
                            <td><?= number_format($item['quantity']) ?></td>
                            <td><?= number_format($item['price_per_unit'], 2) ?></td>
                            <td><?= number_format($item['quantity'] * $item['price_per_unit'], 2) ?></td>
                            <td>
                                <?php $is = $itemStatusMap[$item['status']] ?? ['label' => $item['status'], 'class' => 'bg-secondary'] ?>
                                <span class="badge <?= $is['class'] ?>"><?= $is['label'] ?></span>
                            </td>
                            <td>
                                <?php if ($item['greenhouse_name']): ?>
                                    <span class="badge bg-success">
                                        <i class="bi bi-house me-1"></i>
                                        <?= esc($item['greenhouse_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">Not assigned</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <!-- Sow button: only if item is still pending -->
                                    <?php if ($item['status'] === 'pending'): ?>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#sowModal"
                                                data-item-id="<?= $item['order_item_id'] ?>"
                                                data-crop-id="<?= $item['crop_id'] ?>"
                                                data-crop="<?= esc($item['crop_name']) ?>"
                                                data-qty="<?= $item['quantity'] ?>">
                                            <i class="bi bi-leaf-fill me-1"></i> Sow
                                        </button>
                                    <?php endif; ?>

                                    <!-- Assign greenhouse: only if not yet assigned -->
                                    <?php if (!$item['greenhouse_id']): ?>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#assignModal"
                                                data-item-id="<?= $item['order_item_id'] ?>"
                                                data-crop="<?= esc($item['crop_name']) ?>">
                                            <i class="bi bi-house me-1"></i> Add
                                        </button>
                                    <?php else: ?>
                                        <a href="<?= route_to('greenhouses.crops.unassign', $item['greenhouse_id'], $item['order_item_id']) ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Remove from greenhouse?')">
                                            <i class="bi bi-x"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Sowing Modal -->
<div class="modal fade" id="sowModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Record Sowing</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="sowForm" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="crop_id" id="sowCropId">
                <div class="modal-body">
                    <p class="text-muted mb-3">
                        Crop: <strong id="sowCropName"></strong>
                        &nbsp;|&nbsp; Ordered: <strong id="sowQty"></strong> seedlings
                    </p>
                    <div class="mb-3">
                        <label class="form-label">Tray <span class="text-danger">*</span></label>
                        <select class="form-select" name="tray_id" required>
                            <option value="">Select a tray</option>
                            <?php foreach ($trays as $tray): ?>
                                <option value="<?= $tray['tray_id'] ?>">
                                    <?= esc($tray['tray_code']) ?> (<?= number_format($tray['capacity']) ?> cells)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Seeds Sown <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="seeds_sown"
                               id="sowSeedsInput" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sown Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="sown_date"
                               value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-leaf-fill me-1"></i> Save Sowing
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Assign Greenhouse Modal -->
<div class="modal fade" id="assignModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Assign to Greenhouse</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= route_to('orders.assign.greenhouse') ?>" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="order_item_id" id="assignItemId">
                <input type="hidden" name="redirect_to" value="<?= route_to('orders.show', $order['order_id']) ?>">
                <div class="modal-body">
                    <p class="text-muted mb-3">
                        Assigning: <strong id="assignCropName"></strong>
                    </p>
                    <div class="mb-3">
                        <label class="form-label">Select Greenhouse <span class="text-danger">*</span></label>
                        <select class="form-select" name="greenhouse_id" required>
                            <option value="">Choose a greenhouse</option>
                            <?php foreach ($greenhouses as $gh): ?>
                                <option value="<?= $gh['greenhouse_id'] ?>">
                                    <?= esc($gh['name']) ?>
                                    <?= $gh['location'] ? ' — ' . esc($gh['location']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-house me-1"></i> Assign
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('sowModal').addEventListener('show.bs.modal', function (e) {
    const btn = e.relatedTarget;
    document.getElementById('sowCropId').value        = btn.dataset.cropId;
    document.getElementById('sowCropName').textContent = btn.dataset.crop;
    document.getElementById('sowQty').textContent     = parseInt(btn.dataset.qty).toLocaleString();
    document.getElementById('sowSeedsInput').value    = btn.dataset.qty;
    document.getElementById('sowForm').action =
        '<?= site_url('sowings/store-from-chamber') ?>/' + btn.dataset.itemId;
});

document.getElementById('assignModal').addEventListener('show.bs.modal', function (e) {
    const btn = e.relatedTarget;
    document.getElementById('assignItemId').value        = btn.dataset.itemId;
    document.getElementById('assignCropName').textContent = btn.dataset.crop;
});
</script>

<?= $this->endSection() ?>