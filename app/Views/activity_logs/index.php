<?= $this->extend('layout/base') ?>
<?= $this->section('content') ?>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header pb-0 p-3">
        <h6 class="mb-0">Filter</h6>
    </div>
    <div class="card-body px-3 py-2">
        <form method="GET" action="<?= route_to('activity_logs') ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" class="form-control form-control-sm" name="search"
                        value="<?= esc($filters['search'] ?? '') ?>"
                        placeholder="Search activity...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">User</label>
                    <select class="form-select form-select-sm" name="user_id">
                        <option value="">All users</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['user_id'] ?>"
                                <?= ($filters['user_id'] ?? '') == $user['user_id'] ? 'selected' : '' ?>>
                                <?= esc($user['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">From</label>
                    <input type="date" class="form-control form-control-sm" name="date_from"
                        value="<?= esc($filters['date_from'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">To</label>
                    <input type="date" class="form-control form-control-sm" name="date_to"
                        value="<?= esc($filters['date_to'] ?? '') ?>">
                </div>
                
            </div>
            <div class="row mt-3 d-flex justify-content-center align-items-center">
                 <div class="col-md-3 d-flex gap-2 ">
                    <button type="submit" class="btn btn-primary btn-sm w-100">Filter</button>
                    <a href="<?= route_to('activity_logs') ?>" class="btn btn-secondary btn-sm w-100">Reset</a>
                </div>
            </div>
           
        </form>
    </div>
</div>

<!-- Logs Table -->
<div class="card">
    <div class="card-header pb-0 p-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            Activity Logs
            <span class="text-muted fw-normal fs-6 ms-1">(<?= number_format($total) ?>)</span>
        </h6>
    </div>
    <div class="card-body p-0">
        <?php if (empty($logs)): ?>
            <div class="p-4 text-center text-muted">No activity logs found.</div>
        <?php else: ?>
            <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                    <thead>
                        <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Time</th>
                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">User</th>
                            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Activity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td>
                                    <p class="text-xs font-weight-bold ps-3">
                                        <?= date('d M Y', strtotime($log['timestamp'])) ?><br>
                                        <?= date('H:i:s', strtotime($log['timestamp'])) ?>
                                    </p>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="<?= route_to('users.edit', $log['user_id']) ?>">
                                        <p class="text-xs text-primary">
                                            <?= esc($log['user_name'] ?? 'System') ?>
                                        </p>
                                    </a>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-xs font-weight-bold"><?= esc($log['activity']) ?></p>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="d-flex justify-content-between align-items-center px-3 py-3 border-top">
                    <small class="text-muted">
                        Showing
                        <?= number_format(($page - 1) * $perPage + 1) ?>–<?= number_format(min($page * $perPage, $total)) ?>
                        of <?= number_format($total) ?>
                    </small>
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link"
                                    href="?<?= http_build_query(array_merge($filters, ['page' => $page - 1])) ?>">
                                    &laquo;
                                </a>
                            </li>
                            <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                                <li class="page-item <?= $p === $page ? 'active' : '' ?>">
                                    <a class="page-link"
                                        href="?<?= http_build_query(array_merge($filters, ['page' => $p])) ?>">
                                        <?= $p ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link"
                                    href="?<?= http_build_query(array_merge($filters, ['page' => $page + 1])) ?>">
                                    &raquo;
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>