<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="card shadow-lg mx-4">
    <div class="card-body p-3">
        <div class="row gx-4">
            <div class="col-auto">
                <div class="avatar avatar-xl position-relative">
                    <div class="w-100 border-radius-lg shadow-sm d-flex align-items-center justify-content-center">
                        <i class="bi bi-person-circle text-2xl text-dark opacity-10"></i>
                    </div>
                    
                </div>
            </div>
            <div class="col-auto my-auto">
                <div class="h-100">
                    <h5 class="mb-1">
                        <?= $user['name'] ?>
                    </h5>
                    <p class="mb-0 font-weight-bold text-sm">
                        <?= $user['role'] ?>
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 my-sm-auto ms-sm-auto me-sm-0 mx-auto mt-3">
                <div class="nav-wrapper position-relative end-0">
                    <ul class="nav nav-pills nav-fill p-1" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1 active d-flex align-items-center justify-content-center " data-bs-toggle="tab" href="" role="tab" aria-selected="true">
                                <i class="ni ni-app"></i>
                                <span class="ms-2">App</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1 d-flex align-items-center justify-content-center " data-bs-toggle="tab" href="" role="tab" aria-selected="false">
                                <i class="ni ni-email-83"></i>
                                <span class="ms-2">Messages</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link mb-0 px-0 py-1 d-flex align-items-center justify-content-center " data-bs-toggle="tab" href="" role="tab" aria-selected="false">
                                <i class="ni ni-settings-gear-65"></i>
                                <span class="ms-2">Settings</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <p class="mb-0">Edit Profile</p>

                    </div>
                </div>
                <div class="card-body">
                    <p class="text-uppercase text-sm">User Information</p>
                    <form action="<?= route_to('profile.update') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Username</label>
                                    <input class="form-control" type="text" value="<?= $user['username'] ?>" name="username">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Email address</label>
                                    <input class="form-control" type="email" value="<?= $user['email'] ?>" name="email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Full name</label>
                                    <input class="form-control" type="text" value="<?= $user['name'] ?>" name="name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">Phone Number</label>
                                    <input class="form-control" type="text" value="<?= $user['phone'] ?>" name="phone">
                                </div>
                            </div>
                        </div>
                        <hr class="horizontal dark">
                        <p class="text-uppercase text-sm">Change Password (Leave blank to use current password)</p>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="example-text-input" class="form-control-label">New Password</label>
                                    <input class="form-control" type="password" placeholder="New Password" name="password">
                                </div>
                            </div>

                        </div>
                        <div class="d-flex justify-content-end align-items-center">
                            <button type="submit" class="btn btn-primary btn-sm ms-auto">Save</button>
                        </div>

                        <hr class="horizontal dark">
                    </form>

                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-profile">

                <div class="card-header text-center border-0 pt-0 pt-lg-2 pb-4 pb-lg-3">
                    <h5>Recent Activity</h5>
                </div>
                <div class="card-body pt-0">
                    <ul class="list-group">
                        <?php foreach ($activity as $log): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <p>
                                        <span class="text-sm font-weight-bolder"><?= $log['username'] ?></span><br>
                                        <span class="text-muted text-xs text-info"><?= date('Y-m-d H:i:s', strtotime($log['timestamp'])) ?></span><br>
                                        <span class="text-sm"><?= $log['activity'] ?></span>
                                    </p>
                                </div>
                            </li>
                        <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>