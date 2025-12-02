<?php
/**
 * FILE: admin/pages/partner/delete.php
 * FUNGSI: Menghapus data partner
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PartnerController.php';

// Get partner ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new PartnerController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'ID Partner tidak valid!');
    redirect('admin/pages/partner/index.php');
}
?>