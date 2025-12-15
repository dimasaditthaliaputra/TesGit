<?php
/**
 * FILE: admin/pages/roles/edit.php
 * FUNCTION: Handle role update
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$roleController = new RoleController();

if (!isset($_GET['id'])) {
    setFlashMessage('danger', 'Role ID is missing!');
    redirect('admin/pages/roles/index.php');
}

$id = $_GET['id'];

// Controller's update method handles the POST request, sets flash message, and redirects.
$roleController->update($id);

// Fallback jika ada akses langsung tanpa POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/pages/roles/index.php');
}
?>