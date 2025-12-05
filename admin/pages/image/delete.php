<?php
/**
 * FILE: admin/pages/image/delete.php
 * FUNGSI: Menangani proses penghapusan data project
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ImageController.php';

$controller = new ImageController();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID project tidak valid!');
    redirect('admin/pages/image/index.php');
}
?>