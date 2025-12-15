<?php
/**
 * FILE: admin/pages/content/delete.php
 * FUNCTION: Handles content deletion
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContentController.php';

// Get content ID
$id = isset($_GET['id_content']) ? (int)$_GET['id_content'] : 0;

if ($id > 0) {
    $controller = new ContentController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'Invalid content ID!');
    redirect('admin/pages/content/index.php');
}
?>