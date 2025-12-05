<?php
/**
 * FILE: admin/pages/staff/delete.php
 * FUNGSI: Menghapus data staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/SubPillarsController.php';

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new SubPillarsController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID pilars tidak valid!');
    redirect('admin/pages/subpilars/index.php');
}
?>