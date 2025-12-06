<?php
/**
 * FILE: admin/pages/staff/delete.php
 * FUNGSI: Menghapus data staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/EquipmentsController.php';

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new EquipmentsController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID equipment tidak valid!');
    redirect('admin/pages/equipments/index.php');
}
?>