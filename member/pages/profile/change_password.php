<?php
/**
 * FILE: member/pages/profile/change_password.php
 * FUNCTION: Form for updating user's login password.
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../controllers/ProfileController.php';

$page_title = 'Change Password';

$database = new Database();
$db = $database->getConnection();
$controller = new ProfileController($db);

// Handle POST request (Update Password)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->updatePassword($_SESSION['user_id'] ?? 0);
    // Redirection happens inside the controller (either to self or to login on success)
}

include __DIR__ . '/../../../includes/member_header.php'; 
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Change Password</h3>
                <p class="text-subtitle text-muted">Update your account login password.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo MEMBER_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo MEMBER_URL; ?>pages/profile/index.php">Profile</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Change Password</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Password Update Form</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo MEMBER_URL; ?>pages/profile/change_password.php" method="POST">
                    
                    <div class="mb-3 row">
                        <label for="old_password" class="col-sm-4 col-form-label">Current Password <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="password" class="form-control" id="old_password" name="old_password" required>
                        </div>
                    </div>
                    
                    <div class="mb-3 row">
                        <label for="new_password" class="col-sm-4 col-form-label">New Password <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="confirm_password" class="col-sm-4 col-form-label">Confirm New Password <span class="text-danger">*</span></label>
                        <div class="col-sm-8">
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="<?php echo MEMBER_URL; ?>pages/profile/index.php" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Back to Profile
                        </a>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-lock me-1"></i> Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
include __DIR__ . '/../../../includes/member_footer.php';
?>