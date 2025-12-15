<?php
/**
 * FILE: admin/pages/roles/create.php
 * FUNCTION: Handle role creation
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$roleController = new RoleController();

// Controller's create method handles the POST request, sets flash message, and redirects.
$roleController->create(); 

// Fallback jika ada akses langsung tanpa POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/pages/roles/index.php');
}
?>