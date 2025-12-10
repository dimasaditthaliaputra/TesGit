<?php
/**
 * FILE: member/pages/absence/index.php
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AbsenceController.php';

// Simulate Logged In Member ID (Replace with session logic)
$member_id = $_SESSION['member_id'] ?? 1; 

$page_title = 'Attendance';
$controller = new AbsenceController();
$state = $controller->getDashboardState($member_id);

include __DIR__ . '/../../../includes/member_header.php'; // Adjust path
?>

<div class="page-heading">
    <h3>My Attendance</h3>
</div>

<div class="page-content">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Today's Action</h4>
                </div>
                <div class="card-body text-center">
                    <p class="text-muted mb-4">
                        <?php echo date('l, d F Y'); ?> <br>
                        <span id="live-clock" class="fw-bold fs-4"></span>
                    </p>

                    <?php if ($state['show_checkin']): ?>
                        <a href="formAbsence.php?type=CheckIn" class="btn btn-primary btn-lg w-100">
                            <i class="bi bi-box-arrow-in-right"></i> Check In
                        </a>
                    <?php elseif ($state['show_checkout']): ?>
                        <a href="formAbsence.php?type=CheckOut" class="btn btn-danger btn-lg w-100">
                            <i class="bi bi-box-arrow-right"></i> Check Out
                        </a>
                    <?php else: ?>
                        <div class="alert alert-light-secondary">
                            <i class="bi bi-info-circle"></i> 
                            <?php echo $state['info_message'] ?: 'No actions available.'; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>History</h4>
                </div>
                <div class="card-body">
                    <p>View your attendance history.</p>
                    <a href="logAbsence.php" class="btn btn-outline-primary w-100">
                        View Log <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple Clock
    setInterval(() => {
        const now = new Date();
        document.getElementById('live-clock').innerText = now.toLocaleTimeString();
    }, 1000);
</script>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>