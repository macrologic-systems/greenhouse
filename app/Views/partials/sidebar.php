<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0" href="<?= route_to('dashboard') ?>">
            <img src="<?= base_url('assets/img/logo-ct-dark.png') ?>" width="26px" height="26px" class="navbar-brand-img h-100" alt="main_logo">
            <span class="ms-1 font-weight-bold">Greenhouse</span>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link <?= (current_url() === route_to('dashboard')) ? 'active' : '' ?>" href="<?= route_to('dashboard') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'customers') !== false) ? 'active' : '' ?>" href="<?= route_to('customers') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Customers</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'inventory') !== false) ? 'active' : '' ?>" href="<?= route_to('inventory') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-box-2 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Inventory</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'orders') !== false) ? 'active' : '' ?>" href="<?= route_to('orders') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-cart text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Orders</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'greenhouses') !== false) ? 'active' : '' ?>" href="<?= route_to('greenhouses') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-building text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Greenhouses</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'reports') !== false) ? 'active' : '' ?>" href="<?= route_to('reports') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-chart-pie-35 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'tasks') !== false) ? 'active' : '' ?>" href="<?= route_to('tasks') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-bullet-list-67 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Tasks</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'users') !== false) ? 'active' : '' ?>" href="<?= route_to('users') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Users</span>
                </a>
            </li>
        </ul>
    </div>
    <div class="sidenav-footer mx-3">
        <?php if (session('isLoggedIn')): ?>
        <div class="nav-item mb-2">
            <a class="nav-link" href="<?= route_to('users.edit', session('user_id')) ?>">
                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Profile</span>
            </a>
        </div>
        <div class="nav-item mb-2">
            <a class="nav-link" href="#support-modal" data-bs-toggle="modal">
                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="ni ni-headphones text-dark text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Support</span>
            </a>
        </div>
        <div class="nav-item mb-3">
            <a class="nav-link text-danger" href="<?= route_to('auth.logout') ?>">
                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                    <i class="ni ni-user-run text-danger text-sm opacity-10"></i>
                </div>
                <span class="nav-link-text ms-1">Logout</span>
            </a>
        </div>
        <hr class="horizontal dark my-2">
        <?php endif; ?>
       
    </div>
</aside>
