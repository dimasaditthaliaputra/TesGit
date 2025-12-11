<?php
/**
 * FILE: member/pages/izin/create.php
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberIzinController.php';

$controller = new MemberIzinController();

// Handle Post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->submit();
    exit;
}

// Ambil Riwayat
$history = $controller->getHistory();

$page_title = "Pengajuan Izin";
include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3>Pengajuan Izin / Sakit</h3>
    <p class="text-subtitle text-muted">Formulir untuk mengajukan ketidakhadiran.</p>
</div>

<div class="page-content">
    
    <?php if (function_exists('getFlashMessage') && $flash = getFlashMessage()): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
            <?= $flash['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title">Formulir Baru</h5>
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        
                        <div class="mb-3">
                            <label class="form-label">Tanggal Izin</label>
                            <input type="date" name="dateizin" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Izin</label>
                            <select name="typeizin" class="form-select" required>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Keperluan Lain (Izin)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alasan</label>
                            <textarea name="reasonizin" class="form-control" rows="3" required placeholder="Jelaskan alasan ketidakhadiran..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bukti Lampiran</label>
                            <input type="file" name="proof" class="form-control" required accept=".jpg,.jpeg,.png,.pdf">
                            <div class="form-text text-muted">Format: JPG/PNG/PDF. Max 2MB. (Surat Dokter, dll)</div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-send"></i> Kirim Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="card-title">Riwayat Pengajuan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Alasan</th>
                                    <th>Status</th>
                                    <th>Bukti</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($history && $history->rowCount() > 0): ?>
                                    <?php while ($row = $history->fetch(PDO::FETCH_ASSOC)): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($row['dateizin'])) ?></td>
                                        <td>
                                            <span class="badge bg-<?= ($row['typeizin'] == 'Sakit') ? 'danger' : 'info' ?>">
                                                <?= $row['typeizin'] ?>
                                            </span>
                                        </td>
                                        <td><small><?= htmlspecialchars(substr($row['reasonizin'], 0, 30)) ?>...</small></td>
                                        <td>
                                            <?php 
                                                $s = $row['statusizin'];
                                                $cls = 'secondary';
                                                if($s == 'Pending') $cls = 'warning';
                                                if($s == 'Disetujui') $cls = 'success';
                                                if($s == 'Ditolak') $cls = 'danger';
                                            ?>
                                            <span class="badge bg-<?= $cls ?>"><?= $s ?></span>
                                        </td>
                                        <td>
                                            <a href="<?= UPLOAD_URL . 'izin/' . $row['proofizin'] ?>" target="_blank" class="btn btn-sm btn-light">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat pengajuan.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>