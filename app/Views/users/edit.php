<?= $this->extend('layout/base') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-8 offset-lg-2">
        <div class="card">
            <div class="card-header pb-0 p-3">
                <h6 class="mb-0">Edit User</h6>
            </div>
            <div class="card-body p-4">
                <form method="post" action="<?= route_to('users.update', $user['user_id']) ?>" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <!-- Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control <?= isset($errors) && isset($errors['name']) ? 'is-invalid' : '' ?>" 
                            id="name" 
                            name="name" 
                            value="<?= old('name', $user['name']) ?>"
                            required
                        >
                        <?php if (isset($errors) && isset($errors['name'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['name'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                        <input 
                            type="text" 
                            class="form-control <?= isset($errors) && isset($errors['username']) ? 'is-invalid' : '' ?>" 
                            id="username" 
                            name="username" 
                            value="<?= old('username', $user['username']) ?>"
                            required
                        >
                        <?php if (isset($errors) && isset($errors['username'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['username'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input 
                            type="email" 
                            class="form-control <?= isset($errors) && isset($errors['email']) ? 'is-invalid' : '' ?>" 
                            id="email" 
                            name="email" 
                            value="<?= old('email', $user['email']) ?>"
                            required
                        >
                        <?php if (isset($errors) && isset($errors['email'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['email'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            id="phone" 
                            name="phone" 
                            value="<?= old('phone', $user['phone']) ?>"
                        >
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                        <select class="form-select <?= isset($errors) && isset($errors['role']) ? 'is-invalid' : '' ?>" id="role" name="role" required>
                            <option value="">-- Select Role --</option>
                            <?php foreach ($roles as $key => $label): ?>
                                <option value="<?= $key ?>" <?= old('role', $user['role']) == $key ? 'selected' : '' ?>>
                                    <?= $label ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (isset($errors) && isset($errors['role'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['role'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Password (Optional for Updates) -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password (Leave blank to keep current)</label>
                        <input 
                            type="password" 
                            class="form-control <?= isset($errors) && isset($errors['password']) ? 'is-invalid' : '' ?>" 
                            id="password" 
                            name="password"
                        >
                        <small class="form-text text-muted">Minimum 6 characters. Leave blank to keep current password.</small>
                        <?php if (isset($errors) && isset($errors['password'])): ?>
                            <div class="invalid-feedback d-block"><?= $errors['password'] ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="ni ni-check-bold"></i> Update User
                        </button>
                        <a href="<?= route_to('users') ?>" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
