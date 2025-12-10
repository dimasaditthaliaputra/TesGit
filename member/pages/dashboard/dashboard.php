<?php
/**
 * FILE: member/pages/dashboard/dashboard.php
 * STATUS: FIXED (SQL Relation: Users.id_member -> Lab_Member.id)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../helpers/functions.php';

if (session_status() == PHP_SESSION_NONE) session_start();

// FIX: Sinkronisasi Session ID
if (!isset($_SESSION['user_id']) && isset($_SESSION['id'])) {
    $_SESSION['user_id'] = $_SESSION['id'];
}

// Cek Login
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: " . ADMIN_URL . "pages/auth/login.php"); 
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Inisialisasi
$current_member = [];
$sudah_masuk = false;
$sudah_pulang = false;
$total_project = 0;
$status_izin_terakhir = '-';
$class_izin = 'secondary';
$error_message = '';
$page_title = 'Dashboard Member';

try {
    $query_user = "SELECT m.* FROM lab_member m 
                   JOIN users u ON u.id_member = m.id 
                   WHERE u.id = :uid 
                   LIMIT 1";
                   
    $stmt_user = $db->prepare($query_user);
    $stmt_user->execute([':uid' => $_SESSION['user_id']]);
    $current_member = $stmt_user->fetch(PDO::FETCH_ASSOC);

    if (!$current_member) {
        $error_message = "Error: Data profil member tidak ditemukan atau belum terhubung dengan akun user. Hubungi Admin.";
    } else {
        $member_id = $current_member['id'];
        $today = date('Y-m-d');

        $query_absen = "SELECT * FROM absensi WHERE lab_member_id = :mid AND tanggal = :today";
        $stmt_absen = $db->prepare($query_absen);
        $stmt_absen->execute([':mid' => $member_id, ':today' => $today]);
        $data_absen = $stmt_absen->fetch(PDO::FETCH_ASSOC);

        if ($data_absen) {
            $sudah_masuk = true;
            if ($data_absen['jam_pulang'] != NULL) {
                $sudah_pulang = true;
            }
        }

        $query_proj = "SELECT COUNT(*) as total FROM projects_member WHERE lab_member_id = :mid";
        $stmt_proj = $db->prepare($query_proj);
        $stmt_proj->execute([':mid' => $member_id]);
        $total_project = $stmt_proj->fetch(PDO::FETCH_ASSOC)['total'];

        $query_izin = "SELECT statusizin FROM izin WHERE lab_member_id = :mid ORDER BY id DESC LIMIT 1";
        $stmt_izin = $db->prepare($query_izin);
        $stmt_izin->execute([':mid' => $member_id]);
        $last_izin = $stmt_izin->fetch(PDO::FETCH_ASSOC);

        if ($last_izin) {
            $status_izin_terakhir = ucfirst($last_izin['statusizin']);
            if ($last_izin['statusizin'] == 'Disetujui') $class_izin = 'success';
            elseif ($last_izin['statusizin'] == 'Ditolak') $class_izin = 'danger';
            elseif ($last_izin['statusizin'] == 'Pending') $class_izin = 'warning';
        }
    }

} catch (PDOException $e) {
    $error_message = "Terjadi kesalahan sistem: " . $e->getMessage();
}

include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3>Halo, <?php echo isset($current_member['name']) ? htmlspecialchars($current_member['name']) : 'Member'; ?>!</h3>
    <p class="text-subtitle text-muted">Selamat datang kembali di Dashboard.</p>
</div>

<?php if ($error_message): ?>
    <div class="alert alert-danger"><?php echo $error_message; ?></div>
<?php endif; ?>

<div class="page-content">
    <section class="row">
        
        <div class="col-12 col-lg-4 col-md-6">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon blue mb-2"><i class="fas fa-clock"></i></div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted font-semibold">Absensi Hari Ini</h6>
                            <div class="mt-2">
                                <?php if (!$sudah_masuk): ?>
                                    <span class="badge bg-light-warning text-warning border border-warning">Belum Absen</span>
                                    <a href="../absensi/index.php" class="btn btn-sm btn-primary mt-2 d-block">Absen Masuk</a>
                                <?php elseif ($sudah_masuk && !$sudah_pulang): ?>
                                    <span class="badge bg-light-info text-info border border-info">Sudah Masuk</span>
                                    <a href="../absensi/index.php" class="btn btn-sm btn-danger mt-2 d-block">Absen Pulang</a>
                                <?php else: ?>
                                    <span class="badge bg-light-success text-success border border-success">Selesai (Pulang)</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4 col-md-6">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon purple mb-2"><i class="fas fa-folder-open"></i></div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted font-semibold">Total Project</h6>
                            <h4 class="font-extrabold mb-0"><?php echo $total_project; ?></h4>
                            <a href="../project/index.php" class="text-sm">Lihat Project Saya</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4 col-md-6">
            <div class="card">
                <div class="card-body px-3 py-4-5">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="stats-icon red mb-2"><i class="fas fa-envelope"></i></div>
                        </div>
                        <div class="col-md-8">
                            <h6 class="text-muted font-semibold">Izin Terakhir</h6>
                            <span class="badge bg-<?php echo $class_izin; ?> mt-2">
                                <?php echo $status_izin_terakhir; ?>
                            </span>
                            <br>
                            <a href="../izin/create.php" class="text-sm">Buat Izin Baru</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>
</div>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>