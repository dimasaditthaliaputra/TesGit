<?php
require_once __DIR__ . '/../../../controllers/RolesController.php';
require_once __DIR__ . '/../../../helpers/functions.php';
// Inisialisasi controller
$controller = new RolesController();
$id = $_GET['id'];
// Cek jika ID tidak ada, redirect ke halaman index
if ($controller->delete($id)) {
    setFlashMessage('success', 'Role berhasil dihapus!');
} else {
    setFlashMessage('danger', 'Gagal menghapus role!');
}
// Redirect kembali ke halaman index setelah penghapusan
redirect('admin/pages/roles/index.php');
