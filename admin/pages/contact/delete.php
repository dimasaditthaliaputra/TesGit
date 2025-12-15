<?php
/**
 * FILE: admin/pages/staff/delete.php
 * FUNGSI: Menghapus data staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContactController.php';

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new ContactController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID staff tidak valid!');
    redirect('admin/pages/contact/index.php');
}
?>