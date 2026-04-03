<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-7 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?></h6>
            </div>
            <div class="card-body p-4">

                <div class="alert alert-light border mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Crop</small>
                            <strong><?= esc($sowing['crop_name']) ?></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Tray</small>
                            <strong><?= esc($sowing['tray_code']) ?></strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Seeds Sown</small>
                            <strong><?= number_format($sowing['seeds_sown']) ?></strong>
                        </div>
                    </div>
                </div>

                <form action="<?= route_to('germination.store_entry', $sowing['sowing_id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Chamber / Rack Label</label>
                        <input type="text" class="form-control" name="chamber_label"
                               value="<?= old('chamber_label') ?>" placeholder="e.g. Chamber A, Rack 2">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Entry Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" name="entered_at"
                                   value="<?= old('entered_at', date('Y-m-d\TH:i')) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Expected Exit Date</label>
                            <input type="date" class="form-control" name="expected_out"
                                   value="<?= old('expected_out') ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="2"><?= old('notes') ?></textarea>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('germination.index') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-sign-in-alt me-1"></i> Enter Chamber
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>