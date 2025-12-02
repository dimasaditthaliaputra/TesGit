<?php
/**
 * FILE: admin/pages/staff/delete.php
 * FUNGSI: Menghapus data staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/NewsController.php';

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new NewsController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID news tidak valid!');
    redirect('admin/pages/news/index.php');
}
?>