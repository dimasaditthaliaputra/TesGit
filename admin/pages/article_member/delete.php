<?php
/**
 * FILE: admin/pages/article_member/delete.php
 * FUNCTION: Handles the deletion of an Article Project Member record
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ArticleProjectMemberController.php';

// Get ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new ArticleProjectMemberController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'Invalid Article Member ID!');
    redirect('admin/pages/article_member/index.php');
}
?>