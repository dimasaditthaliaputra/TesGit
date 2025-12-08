<?php
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RolesController.php';

$controller = new RolesController();

// PROCESS SAVE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $role_name = trim($_POST['role_name']);

    if ($role_name == '') {
        setFlashMessage('danger', 'Nama role tidak boleh kosong!');
    } else {
        if ($controller->createRole($role_name)) {
            setFlashMessage('success', 'Role berhasil ditambahkan!');
            redirect('admin/pages/users_roles/index.php');
        } else {
            setFlashMessage('danger', 'Gagal menambah role!');
        }
    }
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="container mt-4">

    <?php showFlashMessage(); ?>

    <form method="POST">
        <h3>Tambah Role Baru</h3>
        <label>Nama Role</label>
        <input type="text" name="role_name" class="form-control" required>

        <div class="mt-3 d-flex justify-content-between">
            <a href="<?php echo ADMIN_URL; ?>pages/roles/index.php" class="btn btn-secondary">Kembali</a>
            <button class="btn btn-primary">Simpan Role</button>
        </div>
    </form>

</div>

<?php include __DIR__ . '/../../../includes/admin_footer.php'; ?>
