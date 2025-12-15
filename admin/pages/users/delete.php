<?php
/**
 * FILE: admin/pages/users/delete.php
 * FUNCTION: Handle user deletion
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/UsersController.php';

// Initialize Controller
$usersController = new UsersController();

// Check for ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // The controller's delete method handles the actual deletion, 
    // sets the flash message, and redirects to index.
    $usersController->delete($id);
} else {
    // Fallback if no ID provided
    redirect('admin/pages/users/index.php');
}
?>