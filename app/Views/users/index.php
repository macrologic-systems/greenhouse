<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0 p-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Users Management</h6>
                <a href="<?= route_to('users.create') ?>" class="btn btn-sm btn-primary">
                    <i class="ni ni-fat-add"></i> Add User
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-flush" id="datatable-basic">
                    <thead class="thead-light">
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <span class="text-sm"><?= $user['name'] ?></span>
                                    </td>
                                    <td>
                                        <span class="text-sm font-weight-bold"><?= $user['username'] ?></span>
                                    </td>
                                    <td>
                                        <span class="text-sm"><?= $user['email'] ?></span>
                                    </td>
                                    <td>
                                        <span class="text-sm"><?= $user['phone'] ?? '-' ?></span>
                                    </td>
                                    <td>
                                        <span class="badge badge-sm bg-<?= 
                                            $user['role'] === 'admin' ? 'danger' : 
                                            ($user['role'] === 'manager' ? 'warning' : 'info') 
                                        ?>">
                                            <?= ucfirst($user['role']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-sm"><?= date('M d, Y', strtotime($user['created_at'])) ?></span>
                                    </td>
                                    <td>
                                        <a href="<?= route_to('users.edit', $user['user_id']) ?>" class="btn btn-sm btn-info text-white">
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
                                <td colspan="6" class="text-center py-4">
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
</div>

<?= $this->endSection() ?>
