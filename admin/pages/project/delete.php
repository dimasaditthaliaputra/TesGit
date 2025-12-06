<?php
/**
 * FILE: admin/pages/project/delete.php
 * FUNCTION: Handles the deletion process of project data
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProjectController.php';

$controller = new ProjectController();

// Get ID from URL request
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Call delete function in Controller
    // The controller handles the actual deletion logic and redirection
    $controller->delete($id);
} else {
    // If ID is invalid, set error message and redirect back
    setFlashMessage('danger', 'Invalid project ID!');
    redirect('admin/pages/project/index.php');
}
?>