<?php
/**
 * FILE: admin/pages/users/create.php
 * FUNCTION: Form to create a new user with Member selection
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/UsersController.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';
// [NEW] Include MembersController to fetch members list
require_once __DIR__ . '/../../../controllers/MemberController.php'; 

$usersController = new UsersController();
$roleController = new RoleController();
$membersController = new MemberController(); // [NEW]

// 1. Handle Save
$usersController->create();

// 2. Fetch Data for Dropdowns
$roles = $roleController->getAll(); 
$members = $membersController->getAll(); // [NEW] Fetch all members

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="container mt-4">
    <div class="card border">
        <div class="card-header">
            <h3>Create New User</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required placeholder="Enter username">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" required placeholder="Enter email address">
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required placeholder="Enter password">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="id_roles" class="form-label">Role</label>
                        <select name="id_roles" id="id_roles" class="form-select" required>
                            <option value="">-- Select Role --</option>
                            <?php if ($roles): ?>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>">
                                        <?php echo $role['role_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_member" class="form-label">Member (Optional)</label>
                        <select name="id_member" id="id_member" class="form-select">
                            <option value="">-- Link to a Member --</option>
                            <?php if ($members): ?>
                                <?php foreach ($members as $member): ?>
                                    <option value="<?php echo $member['id']; ?>">
                                        <?php echo $member['name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <small class="text-muted">Select the member profile associated with this user.</small>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?php echo ADMIN_URL; ?>pages/users/index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../../includes/admin_footer.php'; ?>