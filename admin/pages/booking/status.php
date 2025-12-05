<?php

/**
 * FILE: admin/pages/booking/status.php
 * FUNGSI: Halaman status dan riwayat peminjaman
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BookingController.php';

$page_title = 'Status Peminjaman';
$controller = new BookingController();

// Handle Actions (Return/Complete)
if (isset($_GET['action'], $_GET['id'], $_GET['type'])) {
    $controller->handleAction($_GET['action'], $_GET['type'], $_GET['id']);
}

// Get Data
$data = $controller->getStatusData();
extract($data);

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Status & Riwayat</h3>
                <p class="text-subtitle text-muted">Monitoring peminjaman yang sedang berjalan dan riwayat</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Status</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <?php if (function_exists('getFlashMessage') && $flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
                <?= $flash['message'] ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="statusTabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#ruang">Status Ruangan</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#alat">Status Alat</button></li>
                </ul>
            </div>

            <div class="card-body mt-3">
                <div class="tab-content" id="statusTabsContent">

                    <div class="tab-pane fade show active" id="ruang" role="tabpanel">
                        <h6 class="text-success mb-3"><i class="bi bi-circle-fill small"></i> Sedang Dipinjam</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Ruangan</th>
                                        <th>Selesai</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $ruang_active->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                                            <td><?= htmlspecialchars($row['nama_ruang']) ?></td>
                                            <td><?= date('d M H:i', strtotime($row['tgl_selesai_pinjam'])) ?></td>
                                            <td><a href="?action=complete&type=ruang&id=<?= $row['id_booking_ruang'] ?>" class="btn btn-sm btn-primary" onclick="return confirm('Selesai?')">Selesai</a></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="text-secondary mb-3"><i class="bi bi-clock-history"></i> Riwayat</h6>
                        <div class="table-responsive">
                            <table class="table table-sm text-muted">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Ruangan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $ruang_history->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                                            <td><?= htmlspecialchars($row['nama_ruang']) ?></td>
                                            <td><span class="badge bg-secondary"><?= $row['status_booking'] ?></span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="alat" role="tabpanel">
                        <h6 class="text-success mb-3"><i class="bi bi-circle-fill small"></i> Sedang Dipinjam</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Alat</th>
                                        <th>Jml</th>
                                        <th>Kembali</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $alat_active->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                                            <td><?= htmlspecialchars($row['nama_alat']) ?></td>
                                            <td><?= htmlspecialchars($row['jumlah_dipinjam']) ?></td>
                                            <td><?= date('d M', strtotime($row['tgl_kembali'])) ?></td>
                                            <td><a href="?action=return&type=alat&id=<?= $row['id_booking_alat'] ?>" class="btn btn-info btn-sm" onclick="return confirm('Kembali?')">Kembali</a></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="text-secondary mb-3"><i class="bi bi-clock-history"></i> Riwayat</h6>
                        <div class="table-responsive">
                            <table class="table table-sm text-muted">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Alat</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $alat_history->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                                            <td><?= htmlspecialchars($row['nama_alat']) ?></td>
                                            <td><span class="badge bg-secondary"><?= $row['status_booking'] ?></span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var triggerTabList = [].slice.call(document.querySelectorAll('#statusTabs button'))
        triggerTabList.forEach(function(triggerEl) {
            var tabTrigger = new bootstrap.Tab(triggerEl)
            triggerEl.addEventListener('click', function(event) {
                event.preventDefault()
                tabTrigger.show()
            })
        })
        var hash = window.location.hash;
        if (hash) {
            var triggerEl = document.querySelector('button[data-bs-target="' + hash + '"]');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }
        }
    });
</script>

<?php include __DIR__ . '/../../../includes/admin_footer.php'; ?>