<?php
/**
 * FILE: admin/pages/pilar/delete.php
 * FUNCTION: Deletes pilar data
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PilarController.php';

// Get pilar ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new PilarController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'Invalid Pilar ID!');
    redirect('admin/pages/pilar/index.php');
}
?>