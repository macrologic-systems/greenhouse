<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6><?= $heading ?? 'Edit Task' ?></h6>
            </div>
            <div class="card-body p-4">
                <form action="<?= route_to('tasks.update', $task['task_id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="mb-3">
                        <label for="title" class="form-label">Task Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control <?= (session('errors.title')) ? 'is-invalid' : '' ?>" 
                               id="title" name="title" value="<?= old('title', $task['title']) ?>" required>
                        <?php if (session('errors.title')): ?>
                            <div class="invalid-feedback"><?= session('errors.title') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= old('description', $task['description']) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="assigned_to" class="form-label">Assign To</label>
                            <select class="form-select" id="assigned_to" name="assigned_to">
                                <option value="">Select staff member</option>
                                <?php foreach ($users as $user): ?>
                                    <option value="<?= $user['user_id'] ?>" <?= old('assigned_to', $task['assigned_to']) == $user['user_id'] ? 'selected' : '' ?>>
                                        <?= esc($user['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="greenhouse_id" class="form-label">Greenhouse</label>
                            <select class="form-select" id="greenhouse_id" name="greenhouse_id">
                                <option value="">Select greenhouse</option>
                                <?php foreach ($greenhouses as $greenhouse): ?>
                                    <option value="<?= $greenhouse['greenhouse_id'] ?>" <?= old('greenhouse_id', $task['greenhouse_id']) == $greenhouse['greenhouse_id'] ? 'selected' : '' ?>>
                                        <?= esc($greenhouse['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach ($statuses as $key => $label): ?>
                                <option value="<?= $key ?>" <?= old('status', $task['status']) == $key ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="due_date" class="form-label">Due Date</label>
                        <input type="date" class="form-control" id="due_date" name="due_date" value="<?= old('due_date', $task['due_date']) ?>">
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?= route_to('tasks') ?>" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Task</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
