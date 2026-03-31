<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0"><?= esc($greenhouse['name']) ?></h5>
            <?php if ($greenhouse['location']): ?>
                <small class="text-muted">
                    <i class="fas fa-map-marker-alt me-1"></i><?= esc($greenhouse['location']) ?>
                </small>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= route_to('greenhouses.crops', $greenhouse['greenhouse_id']) ?>"
               class="btn btn-sm btn-outline-primary">
                <i class="fas fa-seedling me-1"></i> Manage Crops
            </a>
            <a href="<?= route_to('greenhouses.edit', $greenhouse['greenhouse_id']) ?>"
               class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-edit me-1"></i> Edit
            </a>
            <a href="<?= route_to('greenhouses') ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h4 class="mb-1"><?= $totalSeedlings ?></h4>
                <p class="text-muted text-sm mb-0">Total Seedlings</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h4 class="mb-1"><?= $totalCrops ?></h4>
                <p class="text-muted text-sm mb-0">Crop Types</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h4 class="mb-1"><?= $totalCustomers ?></h4>
                <p class="text-muted text-sm mb-0">Customers</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body p-3 text-center">
                <h4 class="mb-1"><?= $greenhouse['size'] ? number_format($greenhouse['size'], 1) . ' m²' : '—' ?></h4>
                <p class="text-muted text-sm mb-0">Size</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Assigned crops table -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header pb-0 p-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Crops in this Greenhouse</h6>
                <a href="<?= route_to('greenhouses.crops', $greenhouse['greenhouse_id']) ?>"
                   class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-plus me-1"></i> Assign More
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($assignedItems)): ?>
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-seedling fa-2x mb-2 d-block"></i>
                        No crops assigned yet.
                        <a href="<?= route_to('greenhouses.crops', $greenhouse['greenhouse_id']) ?>">Assign crops</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">#</th>
                                    <th>Crop</th>
                                    <th>Customer</th>
                                    <th>Seedlings</th>
                                    <th>Order Date</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignedItems as $i => $item): ?>
                                    <tr>
                                        <td class="ps-3"><?= $i + 1 ?></td>
                                        <td>
                                            <span class="fw-semibold"><?= esc($item['crop_name']) ?></span>
                                        </td>
                                        <td><?= esc($item['customer_name']) ?></td>
                                        <td><?= number_format($item['quantity']) ?></td>
                                        <td><?= date('d M Y', strtotime($item['order_date'])) ?></td>
                                        <td>
                                            <?php
                                            $statusMap = [
                                                'pending'        => ['label' => 'Pending',          'class' => 'bg-secondary'],
                                                'paid'           => ['label' => 'Paid',              'class' => 'bg-info'],
                                                'seeds_procured' => ['label' => 'Seeds Procured',   'class' => 'bg-primary'],
                                                'sowing'         => ['label' => 'Sowing',            'class' => 'bg-warning text-dark'],
                                                'germination'    => ['label' => 'Germination',       'class' => 'bg-warning text-dark'],
                                                'greenhouse'     => ['label' => 'In Greenhouse',     'class' => 'bg-success'],
                                                'ready'          => ['label' => 'Ready',             'class' => 'bg-success'],
                                                'completed'      => ['label' => 'Completed',         'class' => 'bg-dark'],
                                                'cancelled'      => ['label' => 'Cancelled',         'class' => 'bg-danger'],
                                            ];
                                            $s = $statusMap[$item['status']] ?? ['label' => $item['status'], 'class' => 'bg-secondary'];
                                            ?>
                                            <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
                                        </td>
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

    <!-- Sidebar info -->
    <div class="col-md-4">

        <!-- Greenhouse details -->
        <div class="card mb-4">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Details</h6>
            </div>
            <div class="card-body p-3">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Location</span>
                        <span><?= $greenhouse['location'] ? esc($greenhouse['location']) : '—' ?></span>
                    </li>
                    <li class="mb-2 d-flex justify-content-between">
                        <span class="text-muted">Size</span>
                        <span><?= $greenhouse['size'] ? number_format($greenhouse['size'], 2) . ' m²' : '—' ?></span>
                    </li>
                    <li class="d-flex justify-content-between">
                        <span class="text-muted">Manager</span>
                        <span><?= $manager ? esc($manager['name']) : '—' ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Crop breakdown -->
        <?php if (!empty($assignedItems)): ?>
            <?php
            $cropBreakdown = [];
            foreach ($assignedItems as $item) {
                $name = $item['crop_name'];
                if (!isset($cropBreakdown[$name])) {
                    $cropBreakdown[$name] = 0;
                }
                $cropBreakdown[$name] += $item['quantity'];
            }
            arsort($cropBreakdown);
            ?>
            <div class="card">
                <div class="card-header pb-0 p-3">
                    <h6 class="mb-0">Crop Breakdown</h6>
                </div>
                <div class="card-body p-3">
                    <?php foreach ($cropBreakdown as $cropName => $qty): ?>
                        <?php $pct = $totalSeedlings > 0 ? round(($qty / $totalSeedlings) * 100) : 0 ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="fw-semibold"><?= esc($cropName) ?></small>
                                <small class="text-muted"><?= number_format($qty) ?> (<?= $pct ?>%)</small>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: <?= $pct ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>