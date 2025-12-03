<?php
/**
 * FILE: admin/pages/project/delete.php
 * FUNGSI: Menangani proses penghapusan data project
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProjectController.php';

$controller = new ProjectController();

// Pastikan request ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Panggil fungsi delete di Controller
    $controller->delete($id);
} else {
    // Jika ID tidak valid, set flash message
    setFlashMessage('danger', 'ID project tidak valid!');
    redirect('admin/pages/project/index.php');
}
?>