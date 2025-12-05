<?php

/**
 * FILE: admin/pages/booking/manage.php
 * FUNGSI: Halaman approval peminjaman (Pending)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BookingController.php';

$page_title = 'Kelola Peminjaman';
$controller = new BookingController();

// Handle Actions
if (isset($_GET['action'], $_GET['id'], $_GET['type'])) {
    $controller->handleAction($_GET['action'], $_GET['type'], $_GET['id']);
}

// Get Data
$data = $controller->getManageData();
$ruang_pending = $data['ruang'];
$alat_pending = $data['alat'];

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Kelola Peminjaman</h3>
                <p class="text-subtitle text-muted">Setujui atau tolak ajuan peminjaman baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kelola Booking</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <?php if (function_exists('getFlashMessage') && $flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
                <?= $flash['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="manageTabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="ruang-tab" data-bs-toggle="tab" data-bs-target="#ruang" type="button" role="tab">
                            <i class="bi bi-house-door me-1"></i> Ruangan
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" id="alat-tab" data-bs-toggle="tab" data-bs-target="#alat" type="button" role="tab">
                            <i class="bi bi-tools me-1"></i> Alat
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body mt-3">
                <div class="tab-content" id="manageTabsContent">

                    <div class="tab-pane fade show active" id="ruang" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Ruangan</th>
                                        <th>Waktu</th>
                                        <th>Keperluan</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($ruang_pending->rowCount() > 0): ?>
                                        <?php while ($row = $ruang_pending->fetch(PDO::FETCH_ASSOC)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                                                <td><?= htmlspecialchars($row['nama_ruang']) ?></td>
                                                <td><?= date('d M H:i', strtotime($row['tgl_mulai_pinjam'])) ?></td>
                                                <td><?= htmlspecialchars($row['keperluan']) ?></td>
                                                <td>
                                                    <a href="?action=approve&type=ruang&id=<?= $row['id_booking_ruang'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Setujui?')"><i class="bi bi-check"></i></a>
                                                    <a href="?action=reject&type=ruang&id=<?= $row['id_booking_ruang'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak?')"><i class="bi bi-x"></i></a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">Tidak ada ajuan ruangan baru.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="alat" role="tabpanel">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Peminjam</th>
                                        <th>Alat</th>
                                        <th>Jumlah</th>
                                        <th>Tanggal</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($alat_pending->rowCount() > 0): ?>
                                        <?php while ($row = $alat_pending->fetch(PDO::FETCH_ASSOC)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['nama_peminjam']) ?></td>
                                                <td><?= htmlspecialchars($row['nama_alat']) ?></td>
                                                <td><?= htmlspecialchars($row['jumlah_dipinjam']) ?></td>
                                                <td><?= date('d M Y', strtotime($row['tgl_pinjam'])) ?></td>
                                                <td>
                                                    <a href="?action=approve&type=alat&id=<?= $row['id_booking_alat'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Setujui? Stok akan berkurang.')"><i class="bi bi-check"></i></a>
                                                    <a href="?action=reject&type=alat&id=<?= $row['id_booking_alat'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak?')"><i class="bi bi-x"></i></a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-3">Tidak ada ajuan alat baru.</td>
                                        </tr>
                                    <?php endif; ?>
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
        var triggerTabList = [].slice.call(document.querySelectorAll('#manageTabs button'))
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