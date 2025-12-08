<?php
/**
 * FILE: admin/pages/facilities/delete.php
 * FUNCTION: Handles the deletion of a facility
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/FacilitiesController.php';

// Get facility ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new FacilitiesController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'Invalid facility ID!');
    redirect('admin/pages/facilities/index.php');
}
?>