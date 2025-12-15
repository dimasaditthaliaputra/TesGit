<?php
/**
 * FILE: admin/pages/project/delete.php
 * FUNGSI: Menangani proses penghapusan data project
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/VideoController.php';

$controller = new VideoController();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID project tidak valid!');
    redirect('admin/pages/video/index.php');
}
?>