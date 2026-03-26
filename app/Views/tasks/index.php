<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-8">
        <h3 class="mb-0"><?= $heading ?? 'Tasks' ?></h3>
    </div>
    <div class="col-md-4 text-end">
        <a href="<?= route_to('tasks.create') ?>" class="btn btn-primary">
            <i class="ni ni-fat-add me-2"></i>Add Task
        </a>
    </div>
</div>

<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="text-sm font-weight-bold">Title</th>
                    <th class="text-sm font-weight-bold">Assigned To</th>
                    <th class="text-sm font-weight-bold">Status</th>
                    <th class="text-sm font-weight-bold">Priority</th>
                    <th class="text-sm font-weight-bold">Due Date</th>
                    <th class="text-sm font-weight-bold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tasks)): ?>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td>
                                <p class="text-sm font-weight-bold mb-0"><?= esc($task['title']) ?></p>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= esc($task['assigned_to'] ?? '-') ?></p>
                            </td>
                            <td>
                                <?php 
                                    $statusBadge = match($task['status'] ?? '') {
                                        'pending' => 'bg-gradient-warning',
                                        'in_progress' => 'bg-gradient-info',
                                        'completed' => 'bg-gradient-success',
                                        'cancelled' => 'bg-gradient-danger',
                                        default => 'bg-gradient-secondary'
                                    };
                                ?>
                                <span class="badge badge-sm <?= $statusBadge ?>"><?= ucfirst(str_replace('_', ' ', $task['status'] ?? 'unknown')) ?></span>
                            </td>
                            <td>
                                <?php 
                                    $priorityBadge = match($task['priority'] ?? '') {
                                        'low' => 'bg-gradient-success',
                                        'medium' => 'bg-gradient-warning',
                                        'high' => 'bg-gradient-danger',
                                        default => 'bg-gradient-secondary'
                                    };
                                ?>
                                <span class="badge badge-sm <?= $priorityBadge ?>"><?= ucfirst($task['priority'] ?? 'unknown') ?></span>
                            </td>
                            <td>
                                <p class="text-sm text-secondary mb-0"><?= $task['due_date'] ? date('M d, Y', strtotime($task['due_date'])) : '-' ?></p>
                            </td>
                            <td>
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

<?= $this->endSection() ?>
