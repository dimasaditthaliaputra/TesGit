<?php
/**
 * FILE: member/pages/dashboard/dashboard.php
 * STATUS: FINAL (Modern Minimalist + Consistent Fonts + Preserved Table)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../helpers/functions.php';

// Session
if (session_status() == PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id']) && isset($_SESSION['id'])) {
    $_SESSION['user_id'] = $_SESSION['id'];
}

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: " . ADMIN_URL . "pages/auth/login.php"); 
    exit;
}

// Database & Logic
$database = new Database();
$db = $database->getConnection();

$current_member = [];
$my_projects = [];
$sudah_masuk = false;
$sudah_pulang = false;
$total_project = 0;
$status_izin_terakhir = 'None';
$class_izin = 'secondary';
$error_message = '';
$greeting = 'Welcome';

try {
    // 1. Fetch User
    $query_user = "SELECT m.* FROM lab_member m JOIN users u ON u.id_member = m.id WHERE u.id = :uid LIMIT 1";       
    $stmt_user = $db->prepare($query_user);
    $stmt_user->execute([':uid' => $_SESSION['user_id']]);
    $current_member = $stmt_user->fetch(PDO::FETCH_ASSOC);

    if ($current_member) {
        $member_id = $current_member['id'];
        $today = date('Y-m-d');

        // 2. Attendance
        $query_check_in = "SELECT id FROM absence WHERE lab_member_id = :mid AND date_presence = :today AND presence_type = 'CheckIn'";
        $stmt_check_in = $db->prepare($query_check_in);
        $stmt_check_in->execute([':mid' => $member_id, ':today' => $today]);
        $sudah_masuk = (bool)$stmt_check_in->fetch(PDO::FETCH_ASSOC);

        if ($sudah_masuk) {
            $query_check_out = "SELECT id FROM absence WHERE lab_member_id = :mid AND date_presence = :today AND presence_type = 'CheckOut'";
            $stmt_check_out = $db->prepare($query_check_out);
            $stmt_check_out->execute([':mid' => $member_id, ':today' => $today]);
            $sudah_pulang = (bool)$stmt_check_out->fetch(PDO::FETCH_ASSOC);
        }

        // 3. Projects
        $query_projects = "SELECT p.project_title, p.category, p.start_date, p.is_present
                           FROM projects p
                           JOIN projects_member pm ON p.id = pm.project_id
                           WHERE pm.lab_member_id = :mid
                           ORDER BY p.start_date DESC";
        $stmt_projects = $db->prepare($query_projects);
        $stmt_projects->execute([':mid' => $member_id]);
        $my_projects = $stmt_projects->fetchAll(PDO::FETCH_ASSOC);
        $total_project = count($my_projects);

        // 4. Permissions
        $query_izin = "SELECT permission_status FROM permission WHERE lab_member_id = :mid ORDER BY id DESC LIMIT 1";
        $stmt_izin = $db->prepare($query_izin);
        $stmt_izin->execute([':mid' => $member_id]);
        $last_izin = $stmt_izin->fetch(PDO::FETCH_ASSOC);

        if ($last_izin) {
            $status_izin_terakhir = ucfirst($last_izin['permission_status']);
            if ($last_izin['permission_status'] == 'Approved') $class_izin = 'success';
            elseif ($last_izin['permission_status'] == 'Rejected') $class_izin = 'danger';
            else $class_izin = 'warning'; 
        }
    } else {
        $error_message = "Member profile not found.";
    }
} catch (PDOException $e) {
    $error_message = "System Error: " . $e->getMessage();
}

$hour = date('H');
$greeting = ($hour < 12) ? "Good Morning" : (($hour < 18) ? "Good Afternoon" : (($hour < 22) ? "Good Evening" : "Good Night"));

include __DIR__ . '/../../../includes/member_header.php';
?>

<style>
    /* --- VARIABLES --- */
    :root {
        --primary: #0046ff;
        --primary-dark: #0030b3;
        --accent: #ff6b35;
        --text-dark: #111827;
        --text-gray: #6b7280;
        --bg-body: #f3f4f6;
        --bg-card: #ffffff;
        --border-light: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Inter', sans-serif;
        color: var(--text-gray);
    }

    /* --- TYPOGRAPHY --- */
    h1, h2, h3, h4, h5, .page-heading h3 {
        font-family: 'Poppins', sans-serif !important;
        color: var(--text-dark);
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    /* --- CARDS --- */
    .dashboard-card {
        background: var(--bg-card);
        border: 1px solid var(--border-light);
        border-radius: 16px;
        box-shadow: var(--shadow-md);
        padding: 1.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
    }

    /* --- METRICS & LABELS --- */
    .card-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-weight: 600;
        color: var(--text-gray);
        margin-bottom: 0.5rem;
    }

    .card-metric {
        font-family: 'Poppins', sans-serif;
        font-size: 1.85rem;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1.1;
    }
    
    .card-metric.text-status {
        font-size: 1.4rem; /* Slightly smaller for text status */
    }

    /* --- ICONS --- */
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    
    .bg-soft-blue   { background: #eff6ff; color: var(--primary); }
    .bg-soft-purple { background: #f5f3ff; color: #7c3aed; }
    .bg-soft-orange { background: #fff7ed; color: var(--accent); }

    /* --- BADGES (Modern & Black Text) --- */
    .badge-modern {
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: center;
        color: #000000 !important; /* Strict Black Text */
        border: 1px solid transparent;
    }

    .badge-modern-success { background-color: #d1fae5; }
    .badge-modern-warning { background-color: #fef3c7; }
    .badge-modern-danger  { background-color: #fee2e2; }
    .badge-modern-info    { background-color: #dbeafe; }
    .badge-modern-secondary { background-color: #f3f4f6; }

    /* --- BUTTONS --- */
    .btn-modern {
        width: 100%;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.2s;
        box-shadow: var(--shadow-sm);
    }

    .btn-primary-filled { background-color: var(--primary); color: white; }
    .btn-primary-filled:hover { background-color: var(--primary-dark); color: white; transform: translateY(-1px); }

    .btn-danger-filled { background-color: #dc2626; color: white; }
    .btn-danger-filled:hover { background-color: #b91c1c; color: white; transform: translateY(-1px); }

    .btn-disabled { background-color: #f3f4f6; color: #9ca3af; cursor: not-allowed; box-shadow: none; }

    /* --- TABLE STYLES (PRESERVED) --- */
    .table-modern { width: 100%; border-collapse: separate; border-spacing: 0; }
    .table-modern thead th { background-color: #f9fafb; color: var(--text-gray); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 1rem; border-bottom: 1px solid var(--border-light); }
    .table-modern tbody td { padding: 1rem; border-bottom: 1px solid #f3f4f6; font-size: 0.9rem; color: var(--text-dark); vertical-align: middle; }
    .table-modern tbody tr:last-child td { border-bottom: none; }

</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h3 class="mb-1 fw-bold"><?php echo $greeting; ?>, <?php echo htmlspecialchars($current_member['name']); ?>!</h3>
            <p class="mb-0 text-muted small">Here is your daily activity overview.</p>
        </div>
        <div class="bg-white px-4 py-2 rounded-pill shadow-sm border d-flex align-items-center gap-2">
            <i class="bi bi-calendar-check text-primary"></i>
            <span class="fw-bold text-dark small"><?php echo date('l, d F Y'); ?></span>
        </div>
    </div>
</div>

<?php if ($error_message): ?>
    <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-center rounded-3">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_message; ?>
    </div>
<?php endif; ?>

<div class="page-content mb-4">
    
    <section class="row g-4 mb-4">
        
        <div class="col-12 col-md-4">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="card-label">Attendance</div>
                        <div class="card-metric text-status">
                            <?php if (!$sudah_masuk): ?> Not Checked In
                            <?php elseif (!$sudah_pulang): ?> Working
                            <?php else: ?> Finished
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="icon-box bg-soft-blue">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
                
                <div class="mt-4 pt-2">
                    <?php if (!$sudah_masuk): ?>
                        <a href="../absence/formAbsence.php?type=CheckIn" class="btn-modern btn-primary-filled">
                            Check In Now <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php elseif (!$sudah_pulang): ?>
                        <a href="../absence/formAbsence.php?type=CheckOut" class="btn-modern btn-danger-filled">
                            Check Out Now <i class="bi bi-box-arrow-right"></i>
                        </a>
                    <?php else: ?>
                        <button class="btn-modern btn-disabled">
                            <i class="bi bi-check-circle-fill me-2"></i> Done for Today
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="card-label">Active Projects</div>
                        <div class="card-metric"><?php echo $total_project; ?></div>
                    </div>
                    <div class="icon-box bg-soft-purple">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                </div>
                <div class="mt-4 pt-2">
                    <p class="small text-muted mb-0">
                        You are participating in <strong><?php echo $total_project; ?></strong> projects this semester.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="dashboard-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="card-label">Latest Permission</div>
                        <div class="card-metric text-status"><?php echo $status_izin_terakhir; ?></div>
                    </div>
                    <div class="icon-box bg-soft-orange">
                        <i class="bi bi-envelope-paper"></i>
                    </div>
                </div>
                <div class="mt-4 pt-2">
                    <span class="badge-modern badge-modern-<?php echo $class_izin; ?> w-100 d-block">
                        Status: <?php echo $status_izin_terakhir; ?>
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="row">
        <div class="col-12">
            <div class="dashboard-card p-0 overflow-hidden">
                <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold m-0 text-dark">My Projects</h5>
                </div>
                
                <div class="table-responsive">
                    <table class="table-modern">
                        <thead>
                            <tr>
                                <th>Project Name</th>
                                <th>Category</th>
                                <th>Start Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($my_projects) > 0): ?>
                                <?php foreach ($my_projects as $proj): ?>
                                    <tr>
                                        <td class="fw-bold" style="color: var(--primary);">
                                            <?php echo htmlspecialchars($proj['project_title']); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                <?php echo htmlspecialchars($proj['category']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small">
                                            <?php echo date('d M Y', strtotime($proj['start_date'])); ?>
                                        </td>
                                        <td>
                                            <?php if ($proj['is_present']): ?>
                                                <span class="badge badge-modern badge-modern-success">Active</span>
                                            <?php else: ?>
                                                <span class="badge badge-modern badge-modern-secondary">Completed</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                                        No projects assigned to you yet.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>