<?php
require_once __DIR__ . '/../../../controllers/RolesController.php';
$controller = new RolesController();

$id = $_GET['id'];
$role = $controller->getRoleById($id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['role_name']);
    if ($controller->updateRole($id, $name)) {
        setFlashMessage('success', 'Role berhasil diperbarui!');
        redirect('admin/pages/users_roles/index.php');
    }
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="container mt-4">

    <form method="POST">
        <h3>Edit Nama Role</h3>
        <label>Nama Role</label>
        <input type="text" name="role_name" class="form-control" value="<?= $role['role_name']; ?>" required>

    <div class="mt-4 text-end">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Update
    </button>
    </div>
    </form>
</div>

<?php include __DIR__ . '/../../../includes/admin_footer.php'; ?>
