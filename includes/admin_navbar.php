<nav class="navbar navbar-expand navbar-light navbar-top">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-lg-0 d-flex align-items-center">

                <!-- User Profile Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex align-items-center gap-2 text-gray-600"
                       href="#" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">

                        <!-- <div class="avatar avatar-md2">
                            <img src="<?php echo BASE_URL . 'assets/mazer/static/images/faces/2.jpg'; ?>"
                                 alt="Avatar">
                        </div> -->

                        <div class="text d-none d-lg-block">
                            <h6 class="user-dropdown-name mb-0">
                                <?= session_get('user')?->username ?? 'Username' ?>
                            </h6>
                            <p class="user-dropdown-status text-sm text-muted mb-0">
                                <?= session_get('user')?->role_name ?? 'Admin' ?>
                            </p>
                        </div>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow border">
                        <li>
                            <a class="dropdown-item"
                               href="<?= base_url('admin/profile/' . (session_get('user')?->id ?? '')) ?>">
                                <i class="bi bi-person me-2"></i> Profile
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item d-flex gap-2 text-danger" id="logout-link" style="cursor: pointer;">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
