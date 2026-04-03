<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0 d-flex justify-content-center" href="<?= route_to('dashboard') ?>">
            <img src="<?= base_url('assets/img/logos/plantox.png') ?>" width="120px" class="navbar-brand-img" alt="main_logo">

        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse  w-auto" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'dashboard') !== false) ? 'active' : '' ?>" href="<?= route_to('dashboard') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>


            <!-- <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'purchases') !== false) ? 'active' : '' ?>" href="<?= route_to('purchases') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="bi bi-basket2-fill text-dark text-lg opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Purchases</span>
                </a>
            </li> -->
            <!-- <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'lpo') !== false) ? 'active' : '' ?>" href="<?= route_to('lpo') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="bi bi-receipt text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">LPOs</span>
                </a>
            </li> -->

            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#greenhouse" class="nav-link collapsed" aria-controls="greenhouse" role="button" aria-expanded="false">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="bi bi-houses text-dark text-lg opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Greenhouse</span>
                </a>
                <div class="collapse" id="greenhouse">
                    <ul class="nav ms-4">
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos(current_url(), 'greenhouses') !== false) ? 'active' : '' ?>" href="<?= route_to('greenhouses') ?>">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="ni ni-building text-dark text-sm opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Greenhouses</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos(current_url(), 'germination') !== false) ? 'active' : '' ?>" href="<?= route_to('germination') ?>">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-archive-fill text-dark text-lg opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Germination Chamber</span>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?= (strpos(current_url(), 'crops') !== false) ? 'active' : '' ?>" href="<?= route_to('crops') ?>">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-leaf-fill text-dark text-lg opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Crops</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos(current_url(), 'trays') !== false) ? 'active' : '' ?>" href="<?= route_to('trays') ?>">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-inbox-fill text-dark text-lg opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Trays</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#sales" class="nav-link collapsed" aria-controls="sales" role="button" aria-expanded="false">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="bi bi-receipt-cutoff text-dark text-lg opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Sales</span>
                </a>
                <div class="collapse" id="sales">
                    <ul class="nav ms-4">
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
                                    <i class="bi bi-cart-check-fill text-dark text-lg opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Orders</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos(current_url(), 'payments') !== false) ? 'active' : '' ?>" href="<?= route_to('payments') ?>">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-cash  text-dark text-lg opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Payments</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- <li class="nav-item">
                <a data-bs-toggle="collapse" href="#teamExamples" class="nav-link collapsed" aria-controls="teamExamples" role="button" aria-expanded="false">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-world-2 text-dark text-lg opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Team</span>
                </a>
                <div class="collapse" id="teamExamples">
                    <ul class="nav ms-4">
                        <li class="nav-item ">
                            <a class="nav-link " href="../../pages/team/projects.html">
                                <span class="sidenav-mini-icon"> A </span>
                                <span class="sidenav-normal"> All Projects </span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="../../pages/team/teams.html">
                                <span class="sidenav-mini-icon"> T </span>
                                <span class="sidenav-normal"> Teams </span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="../../pages/team/new-user.html">
                                <span class="sidenav-mini-icon"> N </span>
                                <span class="sidenav-normal"> New User </span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="../../pages/team/overview.html">
                                <span class="sidenav-mini-icon"> P </span>
                                <span class="sidenav-normal"> Profile Overview </span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="../../pages/team/reports.html">
                                <span class="sidenav-mini-icon"> R </span>
                                <span class="sidenav-normal"> Reports </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li> -->


            <li class="nav-item">
                <a class="nav-link <?= (strpos(current_url(), 'reports') !== false) ? 'active' : '' ?>" href="<?= route_to('reports') ?>">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-chart-pie-35 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#users" class="nav-link collapsed" aria-controls="users" role="button" aria-expanded="false">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="bi bi-person-fill text-dark text-lg opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Users</span>
                </a>
                <div class="collapse" id="users">
                    <ul class="nav ms-4">
                        <li class="nav-item">
                            <a class="nav-link <?= (strpos(current_url(), 'users') !== false) ? 'active' : '' ?>" href="<?= route_to('users') ?>">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">All Users</span>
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
                            <a class="nav-link <?= (strpos(current_url(), 'activity') !== false) ? 'active' : '' ?>" href="<?= route_to('activity') ?>">
                                <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                    <i class="bi bi-activity text-dark text-lg opacity-10"></i>
                                </div>
                                <span class="nav-link-text ms-1">Activity</span>
                            </a>
                        </li>

                    </ul>
                </div>
            </li>


        </ul>
    </div>
    <div class="sidenav-footer position-absolute bottom-0 w-85 mx-3 mb-2">
        <?php if (session('isLoggedIn')): ?>
            <div class="btn-group dropup mt-7 w-100 nav-item">
                <div class=" nav-link dropdown-toggle text-primary" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="flex-row d-flex align-items-center justify-content-center">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-circle-08 text-primary text-xl opacity-10"></i>

                        </div>
                        <span class="nav-link-text ms-1"></span> <?= session('username') ?></span>
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-bold-down text-primary text-xs mt-1 opacity-10"></i>

                        </div>
                    </div>

                </div>
                <ul class="dropdown-menu px-2 py-3" aria-labelledby="dropdownMenuButton">
                    <li>
                        <a class="nav-link d-flex" href="<?= route_to('users.edit', session('user_id')) ?>">
                            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                            </div>
                            <span class="nav-link-text ms-1">Profile</span>
                        </a>
                    </li>
                    <li>
                        <a class="nav-link d-flex" href="#support-modal" data-bs-toggle="modal">
                            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="ni ni-headphones text-dark text-sm opacity-10"></i>
                            </div>
                            <span class="nav-link-text ms-1">Support</span>
                        </a>
                    </li>
                    <li>
                        <a class="nav-link text-danger d-flex" href="<?= route_to('auth.logout') ?>">
                            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="bi bi-box-arrow-left text-danger text-lg opacity-10"></i>
                            </div>
                            <span class="nav-link-text ms-1">Logout</span>
                        </a>
                    </li>
                </ul>
            </div>


        <?php endif; ?>
        <hr class="horizontal dark my-2">

    </div>
</aside>