<?php
/**
 * FILE: admin/pages/roles/delete.php
 * FUNCTION: Handle role deletion
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$roleController = new RoleController();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // The controller's delete method handles the actual deletion, 
    // sets the flash message, and redirects to index.
    $roleController->delete($id);
} else {
    // Fallback if no ID provided
    setFlashMessage('danger', 'Role ID is missing!');
    redirect('admin/pages/roles/index.php');
}
?>