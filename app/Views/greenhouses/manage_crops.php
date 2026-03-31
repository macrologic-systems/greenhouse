<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card mb-4">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0"><?= esc($greenhouse['name']) ?> — Assign Crops</h6>
            </div>
            <div class="card-body p-4">

                <?php if (empty($unassignedItems)): ?>
                    <p class="text-muted">No unassigned order items ready for greenhouse placement.</p>
                <?php else: ?>
                    <form action="<?= route_to('greenhouses.crops.assign', $greenhouse['greenhouse_id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="table-responsive mb-3">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:40px">
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th>Customer</th>
                                        <th>Crop</th>
                                        <th>Seedlings</th>
                                        <th>Order Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($unassignedItems as $item): ?>
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="order_item_ids[]"
                                                       value="<?= $item['order_item_id'] ?>"
                                                       class="item-checkbox">
                                            </td>
                                            <td><?= esc($item['customer_name']) ?></td>
                                            <td><?= esc($item['crop_name']) ?></td>
                                            <td><?= $item['quantity'] ?></td>
                                            <td><?= date('d M Y', strtotime($item['order_date'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Assign to <?= esc($greenhouse['name']) ?>
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Already assigned -->
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Currently in <?= esc($greenhouse['name']) ?></h6>
            </div>
            <div class="card-body p-4">
                <?php if (empty($assignedItems)): ?>
                    <p class="text-muted">No crops assigned to this greenhouse yet.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Crop</th>
                                    <th>Seedlings</th>
                                    <th>Order Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignedItems as $i => $item): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= esc($item['customer_name']) ?></td>
                                        <td><?= esc($item['crop_name']) ?></td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td><?= date('d M Y', strtotime($item['order_date'])) ?></td>
                                        <td>
                                            <a href="<?= route_to('greenhouses.crops.unassign', $greenhouse['greenhouse_id'], $item['order_item_id']) ?>"
                                               class="btn btn-sm btn-outline-danger"
                                               onclick="return confirm('Remove this crop from the greenhouse?')">
                                                <i class="fas fa-times"></i>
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
    </div>
</div>

<script>
document.getElementById('selectAll').addEventListener('change', function () {
    document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = this.checked);
});
</script>

<?= $this->endSection() ?>