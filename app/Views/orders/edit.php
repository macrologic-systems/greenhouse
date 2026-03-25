<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Edit Order' ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= route_to('orders.update', $order['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="mb-3">
                        <label for="customer_id" class="form-label">Customer <span class="text-danger">*</span></label>
                        <select class="form-select <?= (session('errors.customer_id')) ? 'is-invalid' : '' ?>" 
                                id="customer_id" name="customer_id" required>
                            <option value="">Select a customer</option>
                            <?php foreach ($customers as $customer): ?>
                                <option value="<?= $customer['id'] ?>" <?= old('customer_id', $order['customer_id']) == $customer['id'] ? 'selected' : '' ?>>
                                    <?= esc($customer['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (session('errors.customer_id')): ?>
                            <div class="invalid-feedback"><?= session('errors.customer_id') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="total_amount" class="form-label">Total Amount (KSh) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control <?= (session('errors.total_amount')) ? 'is-invalid' : '' ?>" 
                               id="total_amount" name="total_amount" value="<?= old('total_amount', $order['total_amount']) ?>" 
                               step="0.01" min="0" required>
                        <?php if (session('errors.total_amount')): ?>
                            <div class="invalid-feedback"><?= session('errors.total_amount') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select class="form-select <?= (session('errors.status')) ? 'is-invalid' : '' ?>" 
                                id="status" name="status" required>
                            <option value="">Select status</option>
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= $key ?>" <?= old('status', $order['status']) == $key ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (session('errors.status')): ?>
                            <div class="invalid-feedback"><?= session('errors.status') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('orders') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
