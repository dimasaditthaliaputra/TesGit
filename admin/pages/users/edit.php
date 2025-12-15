<?php
/**
 * FILE: admin/pages/users/edit.php
 * FUNCTION: Form to edit user with Member selection
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/UsersController.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';
require_once __DIR__ . '/../../../controllers/MemberController.php'; // [NEW]

$usersController = new UsersController();
$roleController = new RoleController();
$membersController = new MemberController();

if (!isset($_GET['id'])) {
    setFlashMessage('danger', 'User ID is missing!');
    redirect('admin/pages/users/index.php');
}

$id = $_GET['id'];

// 1. Handle Update
$usersController->update($id);

// 2. Fetch Data
$user = $usersController->getById($id);
$roles = $roleController->getAll();
$members = $membersController->getAll(); // [NEW]

if (!$user) {
    setFlashMessage('danger', 'User not found!');
    redirect('admin/pages/users/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="container mt-4">
    <div class="card border">
        <div class="card-header">
            <h3>Edit User</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" 
                           value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="text" name="password" id="password" class="form-control" 
                           value="<?php echo htmlspecialchars($user['password']); ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="id_roles" class="form-label">Role</label>
                        <select name="id_roles" id="id_roles" class="form-select" required>
                            <option value="">-- Select Role --</option>
                            <?php if ($roles): ?>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?php echo $role['id']; ?>" 
                                        <?php echo ($role['id'] == $user['id_roles']) ? 'selected' : ''; ?>>
                                        <?php echo $role['role_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="id_member" class="form-label">Member</label>
                        <select name="id_member" id="id_member" class="form-select">
                            <option value="">-- Link to a Member --</option>
                            <?php if ($members): ?>
                                <?php foreach ($members as $member): ?>
                                    <option value="<?php echo $member['id']; ?>" 
                                        <?php echo ($member['id'] == $user['id_member']) ? 'selected' : ''; ?>>
                                        <?php echo $member['name'];?>
                                    </option>
                                    
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?php echo ADMIN_URL; ?>pages/users/index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../../includes/admin_footer.php'; ?>