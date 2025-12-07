<?php
/**
 * FILE: admin/pages/socialmedia/delete.php
 * FUNCTION: Handles the deletion of a social media platform
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/SocialMediaController.php';

// Get social media ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new SocialMediaController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'Invalid social media ID!');
    redirect('admin/pages/socialmedia/index.php');
}
?>