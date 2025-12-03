<nav class="navbar navbar-expand navbar-light navbar-top">
    <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav justify-content-between mb-lg-0 w-100">
                <!-- Jam Realtime -->
                <li class="nav-item d-flex align-items-center me-3">
                    <a href="#" class="burger-btn d-block d-xl-none me-2">
                        <i class="bi bi-justify fs-3"></i>
                    </a>
                    <span class="fw-semibold fs-4 text-dark">Dashboard</span>
                </li>

                <div class="d-flex gap-2 align-items-center">
                    <!-- Notifikasi -->
                    <li class="nav-item dropdown me-1">
                        <a class="nav-link active no-arrow dropdown-toggle text-gray-600" href="#"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-clock-history fs-5 text-dark"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end notification-dropdown border"
                            aria-labelledby="dropdownMenuButton">
                            <li class="dropdown-header">
                                <h6>Notification</h6>
                            </li>
                            <?php
                            $notification = [
                                [
                                    'type' => 'Create',
                                    'description' => 'Berita baru telah dipublikasikan',
                                    'created_at' => '2022-01-01 12:00:00'
                                ],
                                [
                                    'type' => 'Update',
                                    'description' => 'Berita lama telah diupdate',
                                    'created_at' => '2022-01-01 11:00:00'
                                ],
                                [
                                    'type' => 'Delete',
                                    'description' => 'Berita lama telah dihapus',
                                    'created_at' => '2022-01-01 10:00:00'
                                ]
                            ];
                            ?>

                            <?php foreach ($notification as $item): ?>
                                <?php
                                $type = $item['type'];
                                $icon  = $colorMap[$type]['icon']  ?? 'bi-info-circle';
                                $color = $colorMap[$type]['color'] ?? 'text-primary';
                                ?>

                                <li>
                                    <a class="dropdown-item notification-item">
                                        <i class="bi <?= $icon ?> <?= $color ?>" style="margin-right:1rem;"></i>

                                        <div class="notification-content">
                                            <span class="notification-title"><?= $item['description'] ?></span>
                                            <span class="notification-time"><?= $item['created_at'] ?></span>
                                        </div>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                            <li><a class="dropdown-item text-center" href="<?= base_url('admin/log-activity') ?>">Lihat Semua</a></li>
                        </ul>
                    </li>

                    <!-- User Profile -->
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link active text-gray-600" href="#"
                            data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                            <div class="user-dropdown d-lg-flex d-none gap-2">
                                <div class="avatar avatar-md2 me-2">
                                    <img src="<?php echo BASE_URL ?>assets/mazer/static/images/faces/2.jpg"
                                        alt="Avatar">
                                </div>
                                <div class="text">
                                    <h6 class="user-dropdown-name mb-0 fw-semibold text-dark"><?php echo $_SESSION['username'] ?? 'Username'; ?></h6>
                                    <p class="user-dropdown-status text-sm text-dark mb-0"><?php echo $_SESSION['role'] ?? 'Admin'; ?></p>
                                </div>
                            </div>
                        </a>
                    </li>
                </div>
            </ul>
        </div>
    </div>
</nav>