<nav class="navbar navbar-expand navbar-light navbar-top">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav justify-content-between mb-lg-0 w-100">
                <li class="nav-item d-flex align-items-center me-3">
                    <a href="#" class="burger-btn d-block d-xl-none me-2">
                        <i class="bi bi-justify fs-3"></i>
                    </a>
                    <span id="real-time-clock" class="text-secondary navbar-clock-style">
                    </span>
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
                                        Lab Member
                                    </p>
                                </div>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 200px; border-radius: 10px;">
                            <li>
                                <h6 class="dropdown-header">Halo, <?= htmlspecialchars($_SESSION['username'] ?? 'Member'); ?>!</h6>
                            </li>
                            <li><a class="dropdown-item" href="<?php echo MEMBER_URL; ?>pages/profile/index.php"><i class="bi bi-person me-2"></i> Profil Saya</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo ADMIN_URL; ?>pages/auth/logout.php" onclick="return confirm('Are you sure you want to logout?')">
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

<script>
    function updateClock() {
        const now = new Date();

        // Options untuk format tanggal: DATE MMMM YYYY
        const dateOptions = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        };

        // Options untuk format waktu: H:i:S
        const timeOptions = {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false // Menggunakan format 24 jam
        };

        // Format tanggal (misal: Wednesday, December 10, 2025)
        const formattedDate = now.toLocaleDateString('en-US', dateOptions);
        // Format waktu (misal: 21:36:47)
        const formattedTime = now.toLocaleTimeString('en-US', timeOptions);

        const clockElement = document.getElementById('real-time-clock');
        if (clockElement) {
            clockElement.textContent = `${formattedDate} ${formattedTime}`;
        }
    }

    // Panggil fungsi segera saat dimuat dan ulangi setiap 1 detik
    updateClock();
    setInterval(updateClock, 1000);
</script>