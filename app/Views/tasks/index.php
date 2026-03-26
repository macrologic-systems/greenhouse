<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>


<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <span class="alert-text text-white"><?= session('success') ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6><?= $heading ?? 'Tasks' ?></h6>
        <div class="col-md-4 text-end">
            <a href="<?= route_to('tasks.create') ?>" class="btn btn-primary">
                <i class="ni ni-fat-add me-2"></i>Add Task
            </a>
        </div>
    </div>
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Title</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Assigned To</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Priority</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Due Date</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($tasks)): ?>
                        <?php foreach ($tasks as $task): ?>
                            <tr>
                                <td class="ps-2">
                                    <p class="text-secondary text-xs font-weight-bold ps-3"><?= esc($task['title']) ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs font-weight-bold"><?= esc($task['assigned_to_name'] ?? '-') ?></p>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <?php
                                    $statusBadge = match ($task['status'] ?? '') {
                                        'pending' => 'bg-gradient-warning',
                                        'in_progress' => 'bg-gradient-info',
                                        'completed' => 'bg-gradient-success',
                                        'cancelled' => 'bg-gradient-danger',
                                        default => 'bg-gradient-secondary'
                                    };
                                    ?>
                                    <span class="badge badge-sm <?= $statusBadge ?>"><?= ucfirst(str_replace('_', ' ', $task['status'] ?? 'unknown')) ?></span>
                                </td>
                                <td class="align-middle text-center text-sm">
                                    <?php
                                    $priorityBadge = match ($task['priority'] ?? '') {
                                        'low' => 'bg-gradient-success',
                                        'medium' => 'bg-gradient-warning',
                                        'high' => 'bg-gradient-danger',
                                        default => 'bg-gradient-secondary'
                                    };
                                    ?>
                                    <span class="badge badge-sm <?= $priorityBadge ?>"><?= ucfirst($task['priority'] ?? 'unknown') ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs font-weight-bold"><?= $task['due_date'] ? date('M d, Y', strtotime($task['due_date'])) : '-' ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <a href="<?= route_to('tasks.edit', $task['task_id']) ?>" class="btn btn-sm btn-info">Edit</a>
                                    <form action="<?= route_to('tasks.delete', $task['task_id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted">No tasks found. <a href="<?= route_to('tasks.create') ?>">Create one now</a></p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


</div>

<?= $this->endSection() ?>