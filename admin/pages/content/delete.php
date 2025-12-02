<?php
/**
 * FILE: admin/pages/staff/delete.php
 * FUNGSI: Menghapus data staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContentController.php';

// Get staff ID
$id = isset($_GET['id_content']) ? (int)$_GET['id_content'] : 0;

if ($id > 0) {
    $controller = new ContentController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID product tidak valid!');
    redirect('admin/pages/content/index.php');
}
?>