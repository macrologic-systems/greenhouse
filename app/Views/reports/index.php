<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-12">
        <h3 class="mb-0"><?= $heading ?? 'Reports & Analytics' ?></h3>
        <p class="text-muted mt-2">Get insights into your greenhouse operations</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-sm text-muted mb-2">Total Greenhouses</p>
                        <h3 class="font-weight-bolder mb-0"><?= $total_greenhouses ?? 0 ?></h3>
                    </div>
                    <div class="icon icon-shape icon-sm bg-gradient-primary shadow-primary text-center rounded-circle">
                        <i class="ni ni-building text-lg opacity-10"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-sm text-muted mb-2">Total Orders</p>
                        <h3 class="font-weight-bolder mb-0"><?= $total_orders ?? 0 ?></h3>
                    </div>
                    <div class="icon icon-shape icon-sm bg-gradient-success shadow-success text-center rounded-circle">
                        <i class="ni ni-shopping-cart text-lg opacity-10"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-sm text-muted mb-2">Low Stock Items</p>
                        <h3 class="font-weight-bolder mb-0"><?= $low_stock_items ?? 0 ?></h3>
                    </div>
                    <div class="icon icon-shape icon-sm bg-gradient-warning shadow-warning text-center rounded-circle">
                        <i class="ni ni-box text-lg opacity-10"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-sm text-muted mb-2">Total Seedlings</p>
                        <h3 class="font-weight-bolder mb-0"><?= $total_seedlings ?? 0 ?></h3>
                    </div>
                    <div class="icon icon-shape icon-sm bg-gradient-info shadow-info text-center rounded-circle">
                        <i class="ni ni-seed text-lg opacity-10"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Available Reports</h6>
            </div>
            <div class="card-body p-3">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-light border" role="alert">
                            <h6 class="mb-2"><i class="ni ni-chart-line text-info me-2"></i>Sales Report</h6>
                            <p class="text-sm mb-0">View detailed sales analytics and trends</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-light border" role="alert">
                            <h6 class="mb-2"><i class="ni ni-clipboard-clean text-success me-2"></i>Inventory Report</h6>
                            <p class="text-sm mb-0">Track inventory levels and reorder status</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-light border" role="alert">
                            <h6 class="mb-2"><i class="ni ni-building text-warning me-2"></i>Greenhouse Performance</h6>
                            <p class="text-sm mb-0">Analyze greenhouse utilization and production</p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="alert alert-light border" role="alert">
                            <h6 class="mb-2"><i class="ni ni-seed text-danger me-2"></i>Seedling Report</h6>
                            <p class="text-sm mb-0">Monitor seedling growth and germination rates</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
