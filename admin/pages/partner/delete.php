<?php
/**
 * FILE: admin/pages/partner/delete.php
 * FUNCTION: Deletes partner data
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PartnerController.php';

// Get partner ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new PartnerController();
    // Call the delete method on the controller
    $controller->delete($id);
} else {
    // If ID is not valid or missing
    setFlashMessage('danger', 'Invalid Partner ID!');
    redirect('admin/pages/partner/index.php');
}
?>