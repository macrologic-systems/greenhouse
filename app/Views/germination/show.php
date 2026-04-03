<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Batch #<?= $batch['batch_id'] ?> — <?= esc($batch['crop_name']) ?></h6>
        <div class="d-flex gap-2">
            <?php if (!$batch['exited_at']): ?>
                <a href="<?= route_to('germination.exit', $batch['batch_id']) ?>"
                   class="btn btn-sm btn-primary">
                    <i class="fas fa-sign-out-alt me-1"></i> Exit Chamber
                </a>
            <?php endif; ?>
            <a href="<?= route_to('germination.index') ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header pb-0 p-3"><h6 class="mb-0">Batch Info</h6></div>
            <div class="card-body p-3">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Crop</span>
                        <span class="fw-semibold"><?= esc($batch['crop_name']) ?></span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Tray</span>
                        <span><?= esc($batch['tray_code']) ?></span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Seeds Sown</span>
                        <span><?= number_format($batch['seeds_sown']) ?></span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Chamber</span>
                        <span><?= $batch['chamber_label'] ? esc($batch['chamber_label']) : '—' ?></span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Entered At</span>
                        <span><?= date('d M Y H:i', strtotime($batch['entered_at'])) ?></span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Expected Out</span>
                        <span><?= $batch['expected_out'] ? date('d M Y', strtotime($batch['expected_out'])) : '—' ?></span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Exited At</span>
                        <span>
                            <?php if ($batch['exited_at']): ?>
                                <?= date('d M Y H:i', strtotime($batch['exited_at'])) ?>
                            <?php else: ?>
                                <span class="badge bg-success">Still in chamber</span>
                            <?php endif; ?>
                        </span>
                    </li>
                    <?php if ($batch['exited_at']): ?>
                        <li class="mb-2 d-flex justify-content-between">
                            <span class="text-muted">Germination Rate</span>
                            <span class="fw-semibold">
                                <?= $batch['germination_rate'] ?>%
                                (≈ <?= number_format(floor($batch['seeds_sown'] * ($batch['germination_rate'] / 100))) ?> seedlings)
                            </span>
                        </li>
                    <?php endif; ?>
                    <li class="d-flex justify-content-between">
                        <span class="text-muted">Created By</span>
                        <span><?= esc($batch['created_by_name'] ?? '—') ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <?php if ($batch['notes']): ?>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header pb-0 p-3"><h6 class="mb-0">Notes</h6></div>
                <div class="card-body p-3">
                    <p class="mb-0"><?= nl2br(esc($batch['notes'])) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>