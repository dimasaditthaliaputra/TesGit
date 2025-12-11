<?php
/**
 * FILE: admin/pages/attendance_settings/index.php
 * FUNCTION: Page to manage Attendance Settings (single row R&U)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AttendanceSettingController.php';

$page_title = 'Attendance Settings';
$controller = new AttendanceSettingController();

// Handle form submission (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update();
}

// Get current settings data
$settings = $controller->getSettings();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Attendance Settings</h3>
                <p class="text-subtitle text-muted">Configure the time window for member attendance.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Settings</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Attendance Time Configuration</h5>
                <?php if ($settings && $settings['updated_at']): ?>
                    <small class="text-muted">Last updated: <?php echo date('d F Y H:i:s', strtotime($settings['updated_at'])); ?></small>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if (!$settings): ?>
                    <div class="alert alert-danger">Settings data could not be loaded or initialized.</div>
                <?php else: ?>
                    <form action="" method="POST">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="clock_in_start_time" class="form-label">Clock In Start Time (WIB) <span class="text-danger">*</span></label>
                                    <input type="time"
                                        class="form-control"
                                        id="clock_in_start_time"
                                        name="clock_in_start_time"
                                        value="<?php echo htmlspecialchars($settings['clock_in_start_time'] ?? '07:00:00'); ?>"
                                        required>
                                    <small class="text-muted">Waktu paling awal member bisa Clock In.</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="clock_in_end_time" class="form-label">Clock In End Time (WIB) <span class="text-danger">*</span></label>
                                    <input type="time"
                                        class="form-control"
                                        id="clock_in_end_time"
                                        name="clock_in_end_time"
                                        value="<?php echo htmlspecialchars($settings['clock_in_end_time'] ?? '09:00:00'); ?>"
                                        required>
                                    <small class="text-muted">Waktu paling lambat member dianggap Clock In tepat waktu.</small>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="clock_out_start_time" class="form-label">Clock Out Start Time (WIB) <span class="text-danger">*</span></label>
                                    <input type="time"
                                        class="form-control"
                                        id="clock_out_start_time"
                                        name="clock_out_start_time"
                                        value="<?php echo htmlspecialchars($settings['clock_out_start_time'] ?? '15:00:00'); ?>"
                                        required>
                                    <small class="text-muted">Waktu paling awal member Clock Out.</small>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Settings
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </section>
</div>

<?php
include __DIR__ . '/../../../includes/admin_footer.php';
?>