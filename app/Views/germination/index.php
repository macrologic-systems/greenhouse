<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<!-- Add this to the top of the view, before the summary cards -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="mb-0">Germination Chamber</h5>
    </div>
    <a href="<?= route_to('orders') ?>" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Add Order Item
    </a>
</div>

<!-- Summary -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h4 class="mb-1 text-warning"><?= count($readyToSow) ?></h4>
                <p class="text-muted text-sm mb-0">Ready to Sow</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h4 class="mb-1 text-info"><?= count($pendingSowings) ?></h4>
                <p class="text-muted text-sm mb-0">Awaiting Chamber Entry</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h4 class="mb-1 <?= $overdueCount > 0 ? 'text-danger' : 'text-success' ?>">
                    <?= count($activeBatches) ?>
                    <?= $overdueCount > 0 ? "<small class='text-danger'>({$overdueCount} overdue)</small>" : '' ?>
                </h4>
                <p class="text-muted text-sm mb-0">In Chamber</p>
            </div>
        </div>
    </div>
</div>

<!-- Stage 1: Ready to sow -->
<div class="card mb-4">
    <!-- Replace the Ready to Sow card header -->
    <div class="card-header pb-0 p-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <span class="badge bg-warning text-dark me-2">1</span>
            Ready to Sow
        </h6>
        <a href="<?= route_to('orders') ?>" class="btn btn-sm btn-outline-warning">
            <i class="fas fa-plus me-1"></i> Add from Orders
        </a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($readyToSow)): ?>
            <div class="p-4 text-center text-muted">No order items ready for sowing.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Order</th>
                            <th>Customer</th>
                            <th>Crop</th>
                            <th>Seedlings Ordered</th>
                            <th>Order Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($readyToSow as $item): ?>
                            <tr>
                                <td class="ps-3">
                                    <a href="<?= route_to('orders.show', $item['order_id']) ?>"
                                        class="text-decoration-none">
                                        #<?= $item['order_id'] ?>
                                    </a>
                                </td>
                                <td><?= esc($item['customer_name']) ?></td>
                                <td class="fw-semibold"><?= esc($item['crop_name']) ?></td>
                                <td><?= number_format($item['quantity']) ?></td>
                                <td><?= date('d M Y', strtotime($item['order_date'])) ?></td>
                                <td>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-warning"
                                        data-bs-toggle="modal"
                                        data-bs-target="#sowModal"
                                        data-item-id="<?= $item['order_item_id'] ?>"
                                        data-crop-id="<?= $item['crop_id'] ?>"
                                        data-crop="<?= esc($item['crop_name']) ?>"
                                        data-qty="<?= $item['quantity'] ?>">
                                        <i class="fas fa-seedling me-1"></i> Record Sowing
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Stage 2: Sowed, awaiting chamber entry -->
<div class="card mb-4">
    <div class="card-header pb-0 p-3">
        <h6 class="mb-0">
            <span class="badge bg-info me-2">2</span>
            Awaiting Chamber Entry
        </h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($pendingSowings)): ?>
            <div class="p-4 text-center text-muted">No sowings waiting to enter the chamber.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Order</th>
                            <th>Crop</th>
                            <th>Tray</th>
                            <th>Seeds Sown</th>
                            <th>Sown Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingSowings as $sowing): ?>
                            <tr>
                                <td class="ps-3">
                                    <a href="<?= route_to('orders.show', $sowing['order_id']) ?>"
                                        class="text-decoration-none">
                                        #<?= $sowing['order_id'] ?>
                                    </a>
                                </td>
                                <td class="fw-semibold"><?= esc($sowing['crop_name']) ?></td>
                                <td><?= esc($sowing['tray_code']) ?></td>
                                <td><?= number_format($sowing['seeds_sown']) ?></td>
                                <td><?= date('d M Y', strtotime($sowing['sown_date'])) ?></td>
                                <td>
                                    <a href="<?= route_to('germination.enter', $sowing['sowing_id']) ?>"
                                        class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-sign-in-alt me-1"></i> Enter Chamber
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Stage 3: Active in chamber -->
<div class="card">
    <div class="card-header pb-0 p-3">
        <h6 class="mb-0">
            <span class="badge bg-success me-2">3</span>
            Active in Chamber
        </h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($activeBatches)): ?>
            <div class="p-4 text-center text-muted">No batches currently in the chamber.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Crop</th>
                            <th>Tray</th>
                            <th>Seeds Sown</th>
                            <th>Chamber</th>
                            <th>Entered</th>
                            <th>Expected Out</th>
                            <th>Days In</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeBatches as $batch): ?>
                            <?php
                            $daysIn    = (int) floor((time() - strtotime($batch['entered_at'])) / 86400);
                            $isOverdue = !empty($batch['expected_out'])
                                && strtotime($batch['expected_out']) < strtotime('today');
                            ?>
                            <tr class="<?= $isOverdue ? 'table-warning' : '' ?>">
                                <td class="ps-3 fw-semibold"><?= esc($batch['crop_name']) ?></td>
                                <td><?= esc($batch['tray_code']) ?></td>
                                <td><?= number_format($batch['seeds_sown']) ?></td>
                                <td>
                                    <?= $batch['chamber_label']
                                        ? '<span class="badge bg-secondary">' . esc($batch['chamber_label']) . '</span>'
                                        : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td><?= date('d M Y', strtotime($batch['entered_at'])) ?></td>
                                <td>
                                    <?php if ($batch['expected_out']): ?>
                                        <span class="<?= $isOverdue ? 'text-danger fw-semibold' : '' ?>">
                                            <?= date('d M Y', strtotime($batch['expected_out'])) ?>
                                            <?= $isOverdue ? ' <i class="bi bi-exclamation-circle"></i>' : '' ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $daysIn > 14 ? 'bg-danger' : ($daysIn > 7 ? 'bg-warning text-dark' : 'bg-success') ?>">
                                        <?= $daysIn ?>d
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= route_to('germination.show', $batch['batch_id']) ?>"
                                            class="btn btn-sm btn-outline-secondary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= route_to('germination.exit', $batch['batch_id']) ?>"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-box-arrow-right me-1"></i> Exit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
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
                <input type="hidden" name="crop_id" id="modalCropId">
                <div class="modal-body">
                    <p class="text-muted mb-3">
                        Crop: <strong id="modalCropName"></strong>
                        &nbsp;|&nbsp; Ordered: <strong id="modalQty"></strong> seedlings
                    </p>

                    <div class="mb-3">
                        <label class="form-label">Tray <span class="text-danger">*</span></label>
                        <select class="form-select" name="tray_id" required>
                            <option value="">Select a tray</option>
                            <?php foreach ($trays as $tray): ?>
                                <option value="<?= $tray['tray_id'] ?>">
                                    <?= esc($tray['tray_code']) ?> (<?= $tray['capacity'] ?> cells)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Seeds Sown <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="seeds_sown"
                            id="modalSeedsSown" min="1" required>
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
                        <i class="fas fa-seedling me-1"></i> Save Sowing
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('sowModal').addEventListener('show.bs.modal', function(e) {
        const btn = e.relatedTarget;
        document.getElementById('modalCropId').value = btn.dataset.cropId;
        document.getElementById('modalCropName').textContent = btn.dataset.crop;
        document.getElementById('modalQty').textContent = parseInt(btn.dataset.qty).toLocaleString();
        document.getElementById('modalSeedsSown').value = btn.dataset.qty;
        document.getElementById('sowForm').action =
            '<?= site_url('sowings/store-from-chamber') ?>/' + btn.dataset.itemId;
    });
</script>

<?= $this->endSection() ?>