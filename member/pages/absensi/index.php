<?php
/**
 * FILE: member/pages/absensi/index.php
 * STATUS: FIXED
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberAbsensiController.php';

$page_title = 'Absensi Harian';
$controller = new MemberAbsensiController();

// 1. Handle POST (Tombol Ditekan)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] == 'clockin') {
    $controller->clockIn();
    exit;
}

// 2. Ambil Data
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$result = $controller->getPaginated($page, $limit);

// Extract Data
$historyList     = $result['data'];
$pagination      = $result['pagination'];
$total           = $result['total'];
$status_hari_ini = $result['status_hari_ini'];
$jam_masuk_now   = $result['jam_masuk_hari_ini'];

include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3><?= $page_title ?></h3>
    <p class="text-subtitle text-muted">Catat kehadiran harian Anda (Masuk & Pulang).</p>
</div>

<div class="page-content">
    
    <?php if (function_exists('getFlashMessage') && $flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
            <?= $flash['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center shadow-sm">
                <div class="card-body py-5">
                    <h5 class="text-muted mb-2"><?= date('l, d F Y') ?></h5>
                    <h2 class="font-bold mb-4 text-primary" id="live-clock"><?= date('H:i:s') ?></h2>

                    <?php if ($status_hari_ini == 'belum_absen'): ?>
                        <div class="text-primary my-3"><i class="bi bi-fingerprint" style="font-size: 4rem;"></i></div>
                        <h4 class="mb-1">Belum Absen</h4>
                        <p class="text-muted mb-4">Silakan absen masuk.</p>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="clockin">
                            <button type="submit" class="btn btn-primary btn-lg w-100 shadow rounded-pill">
                                <i class="bi bi-box-arrow-in-right"></i> ABSEN MASUK
                            </button>
                        </form>

                    <?php elseif ($status_hari_ini == 'sudah_masuk'): ?>
                        <div class="text-warning my-3"><i class="bi bi-hourglass-split" style="font-size: 4rem;"></i></div>
                        <h4 class="mb-1">Sedang Beraktivitas</h4>
                        <p class="text-muted mb-4">
                            Masuk pukul: <strong><?= date('H:i', strtotime($jam_masuk_now)) ?></strong><br>
                            Klik tombol di bawah jika ingin pulang.
                        </p>
                        
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="clockin">
                            <button type="submit" class="btn btn-danger btn-lg w-100 shadow rounded-pill">
                                <i class="bi bi-box-arrow-left"></i> ABSEN PULANG
                            </button>
                        </form>

                    <?php else: ?>
                        <div class="text-success my-3"><i class="bi bi-check-circle-fill" style="font-size: 4rem;"></i></div>
                        <h4 class="mb-1">Selesai</h4>
                        <p class="text-muted mb-4">Absensi hari ini tuntas.</p>
                        <button class="btn btn-secondary btn-lg w-100 shadow rounded-pill" disabled>SUDAH PULANG</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header"><h5 class="card-title mb-0">Riwayat Kehadiran</h5></div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Masuk</th>
                                    <th>Pulang</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($total > 0 && $historyList): ?>
                                    <?php while ($row = $historyList->fetch(PDO::FETCH_ASSOC)): 
                                        $jam_plg = $row['jam_pulang'] ? date('H:i', strtotime($row['jam_pulang'])) : '-';
                                    ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                                        <td><?= date('H:i', strtotime($row['jam_masuk'])) ?></td>
                                        <td><?= $jam_plg ?></td>
                                        <td><span class="badge bg-success"><?= $row['status_kehadiran'] ?></span></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center py-4">Belum ada data.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    setInterval(() => {
        document.getElementById('live-clock').innerText = new Date().toLocaleTimeString('en-GB');
    }, 1000);
</script>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>