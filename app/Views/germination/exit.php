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
                        <div class="col-md-3">
                            <small class="text-muted d-block">Crop</small>
                            <strong><?= esc($batch['crop_name']) ?></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Tray</small>
                            <strong><?= esc($batch['tray_code']) ?></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Seeds Sown</small>
                            <strong><?= number_format($batch['seeds_sown']) ?></strong>
                        </div>
                        <div class="col-md-3">
                            <small class="text-muted d-block">Days In Chamber</small>
                            <strong><?= (int) floor((time() - strtotime($batch['entered_at'])) / 86400) ?>d</strong>
                        </div>
                    </div>
                </div>

                <form action="<?= route_to('germination.process_exit', $batch['batch_id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label">Germination Rate (%) <span class="text-danger">*</span></label>
                        <input type="number"
                               class="form-control <?= session('errors.germination_rate') ? 'is-invalid' : '' ?>"
                               name="germination_rate" id="germination_rate"
                               value="<?= old('germination_rate') ?>"
                               step="0.01" min="0" max="100" required>
                        <?php if (session('errors.germination_rate')): ?>
                            <div class="invalid-feedback"><?= session('errors.germination_rate') ?></div>
                        <?php endif; ?>
                        <div class="form-text text-success fw-semibold" id="seedlingsEstimate"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea class="form-control" name="notes" rows="2"><?= old('notes', $batch['notes']) ?></textarea>
                    </div>

                    <hr class="my-4">

                    <h6 class="mb-1">Assign to Greenhouse</h6>
                    <p class="text-muted small mb-3">
                        Optional — assign these seedlings to a greenhouse now, or do it later from the order page.
                    </p>

                    <div class="mb-3">
                        <label class="form-label">Greenhouse</label>
                        <select class="form-select" name="greenhouse_id">
                            <option value="">Assign later</option>
                            <?php foreach ($greenhouses as $gh): ?>
                                <option value="<?= $gh['greenhouse_id'] ?>">
                                    <?= esc($gh['name']) ?>
                                    <?= $gh['location'] ? ' — ' . esc($gh['location']) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('germination.index') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-out-alt me-1"></i> Exit Chamber
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const seedsSown = <?= (int) $batch['seeds_sown'] ?>;
document.getElementById('germination_rate').addEventListener('input', function () {
    const rate = parseFloat(this.value);
    const el   = document.getElementById('seedlingsEstimate');
    if (!isNaN(rate) && rate >= 0 && rate <= 100) {
        const est = Math.floor(seedsSown * (rate / 100));
        el.textContent = `≈ ${est.toLocaleString()} viable seedlings from ${seedsSown.toLocaleString()} sown`;
    } else {
        el.textContent = '';
    }
});
</script>

<?= $this->endSection() ?>