<?php
/**
 * FILE: admin/pages/staff/delete.php
 * FUNGSI: Menghapus data staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberController.php';

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new MemberController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID member tidak valid!');
    redirect('admin/pages/member/index.php');
}
?>