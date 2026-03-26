<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<?php if (session()->has('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6>Users Management</h6>
        <a href="<?= route_to('users.create') ?>" class="btn btn-sm btn-primary">
            <i class="ni ni-fat-add"></i> Add User
        </a>
    </div>
    <div class="class-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Name</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Username</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Phone</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Created Date</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td class="ps-2">
                                    <p class="text-secondary text-xs font-weight-bold ps-3"><?= $user['name'] ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs font-weight-bold"><?= $user['username'] ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= $user['email'] ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= $user['phone'] ?? '-' ?></p>
                                </td>
                                <td class="align-middle text-center">
                                    <span class="badge badge-sm bg-<?= 
                                        $user['role'] === 'admin' ? 'danger' : 
                                        ($user['role'] === 'manager' ? 'warning' : 'info') 
                                    ?>">
                                        <?= ucfirst($user['role']) ?>
                                    </span>
                                </td>
                                <td class="align-middle text-center">
                                    <p class="text-secondary text-xs"><?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                                </td>
                                <td class="d-flex justify-content-center gap-2 align-items-center\">
                                    <a href="<?= route_to('users.edit', $user['user_id']) ?>" class=\"btn btn-sm btn-info text-white\">
                                        <i class="ni ni-ruler-pencil"></i> Edit
                                    </a>
                                    <form method="post" action="<?= route_to('users.delete', $user['user_id']) ?>" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="ni ni-fat-remove"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted">No users found.</p>
                                <a href="<?= route_to('users.create') ?>" class="btn btn-sm btn-primary">Create First User</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
