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
                    <div class="d-flex gap-2 align-items-center">
                        <li class="nav-item dropdown">
                            <a class="nav-link text-gray-600" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="far fa-envelope"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border">
                                <li>
                                    <h6 class="dropdown-header">Pesan Masuk</h6>
                                </li>
                                <li><a class="dropdown-item text-muted text-sm" href="#">Belum ada pesan baru</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link text-gray-600 position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="far fa-bell"></i>

                                <span class="notif-badge"></span>
                            </a>

                            <?php
                            $notification = [
                                [
                                    'type' => 'Create',
                                    'description' => 'Berita baru dipublikasikan',
                                    'time' => '2 menit lalu'
                                ],
                                [
                                    'type' => 'Update',
                                    'description' => 'Berita "Kebijakan Baru" diupdate',
                                    'time' => '1 jam lalu'
                                ],
                                [
                                    'type' => 'Delete',
                                    'description' => 'Data lama telah dihapus',
                                    'time' => 'Kemarin'
                                ]
                            ];

                            $colorMap = [
                                'Create' => [
                                    'icon' => 'bi-plus-lg',
                                    'bg' => 'bg-success bg-opacity-10',
                                    'text' => 'text-success'
                                ],
                                'Update' => [
                                    'icon' => 'bi-pencil-fill',
                                    'bg' => 'bg-warning bg-opacity-10',
                                    'text' => 'text-warning'
                                ],
                                'Delete' => [
                                    'icon' => 'bi-trash-fill',
                                    'bg' => 'bg-danger bg-opacity-10',
                                    'text' => 'text-danger'
                                ]
                            ];
                            ?>

                            <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 320px; border-radius: 10px;">
                                <li class="dropdown-header d-flex justify-content-between align-items-center py-3 px-3">
                                    <h6 class="mb-0 fw-bold">Notifikasi</h6>
                                    <span class="badge bg-primary rounded-pill"><?= count($notification) ?> Baru</span>
                                </li>

                                <li>
                                    <hr class="dropdown-divider my-0">
                                </li>

                                <?php if (empty($notification)): ?>
                                    <li class="p-4 text-center text-muted">
                                        <small>Tidak ada notifikasi baru</small>
                                    </li>
                                <?php else: ?>

                                    <div style="max-height: 300px; overflow-y: auto;"> <?php foreach ($notification as $item): ?>
                                            <?php
                                                                                            $type   = $item['type'];
                                                                                            $style  = $colorMap[$type] ?? ['icon' => 'bi-info-circle', 'bg' => 'bg-primary bg-opacity-10', 'text' => 'text-primary'];
                                            ?>

                                            <li>
                                                <a class="dropdown-item d-flex align-items-start py-3 px-3 border-bottom" href="#">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="d-flex align-items-center justify-content-center rounded-circle <?= $style['bg'] ?> <?= $style['text'] ?>"
                                                            style="width:40px;height:40px;">
                                                            <i class="bi <?= $style['icon'] ?> icon-fix"></i>
                                                        </div>
                                                    </div>

                                                    <div class="flex-grow-1">
                                                        <p class="mb-1 text-dark text-wrap" style="font-size: 0.9rem; line-height: 1.2;">
                                                            <?= htmlspecialchars($item['description']) ?>
                                                        </p>
                                                        <small class="text-muted d-flex align-items-center gap-1 mt-2"
                                                            style="font-size:0.75rem; line-height:1; height:14px;">
                                                            <i class="bi bi-clock" style="font-size:0.85rem; display:flex; align-items:center;"></i>
                                                            <?= $item['time'] ?>
                                                        </small>
                                                    </div>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </div>

                                <?php endif; ?>

                                <li><a class="dropdown-item text-center py-2 text-primary fw-bold small" href="#">Lihat Semua Notifikasi</a></li>
                            </ul>
                        </li>
                    </div>

                    <div style="width:1px;height:28px;background:#dcdcdc;"></div>

                    <li class="nav-item dropdown me-3">
                        <a class="nav-link active text-gray-600" href="#" data-bs-toggle="dropdown" data-bs-display="static">
                            <div class="user-dropdown d-lg-flex d-none gap-2 align-items-center">
                                <div class="avatar avatar-md3 me-1">
                                    <img src="<?php echo BASE_URL ?>assets/mazer/static/images/faces/2.jpg" alt="Avatar">
                                </div>
                                <div class="text">
                                    <h6 class="user-dropdown-name mb-0 text-dark" style="font-weight:500;">
                                        <?= $_SESSION['username'] ?? 'Username' ?>
                                    </h6>
                                    <p class="user-dropdown-status text-sm text-dark mb-0" style="font-weight:400;">
                                        <?= $_SESSION['role'] ?? 'Admin' ?>
                                    </p>
                                </div>
                            </div>
                        </a>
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