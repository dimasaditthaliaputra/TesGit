<nav class="navbar navbar-expand navbar-light navbar-top">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav justify-content-between mb-lg-0 w-100">
                <li class="nav-item d-flex align-items-center me-3">
                    <a href="#" class="burger-btn d-block d-xl-none me-2">
                        <i class="bi bi-justify fs-3"></i>
                    </a>
                    <span class="fw-semibold fs-5 text-dark">Member Area</span>
                </li>

                <div class="d-flex gap-2 align-items-center">
                    
                    <div style="width:1px;height:28px;background:#dcdcdc;" class="d-none d-lg-block"></div>

                    <li class="nav-item dropdown me-3">
                        <a class="nav-link active text-gray-600" href="#" data-bs-toggle="dropdown" data-bs-display="static">
                            <div class="user-dropdown d-lg-flex d-none gap-2 align-items-center">
                                <div class="avatar avatar-md3 me-1">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['username'] ?? 'Member'); ?>&background=28a745&color=fff" alt="Avatar">
                                </div>
                                <div class="text">
                                    <h6 class="user-dropdown-name mb-0 text-dark" style="font-weight:500;">
                                        <?= htmlspecialchars($_SESSION['username'] ?? 'Mahasiswa'); ?>
                                    </h6>
                                    <p class="user-dropdown-status text-sm text-dark mb-0" style="font-weight:400;">
                                        Anggota Lab
                                    </p>
                                </div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 200px; border-radius: 10px;">
                             <li>
                                <h6 class="dropdown-header">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Member'); ?>!</h6>
                            </li>
                            <li><a class="dropdown-item" href="<?php echo MEMBER_URL; ?>pages/profile/index.php"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo ADMIN_URL; ?>pages/auth/logout.php" onclick="return confirm('Yakin ingin logout?')">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </li>

                </div>

            </ul>
        </div>
    </div>
</nav>