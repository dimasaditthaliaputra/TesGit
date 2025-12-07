<?php
/**
 * FILE: admin/pages/member/delete.php
 * FUNCTION: Handles the deletion of a member
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberController.php';

// Get member ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $controller = new MemberController();
    $controller->delete($id);
} else {
    setFlashMessage('danger', 'Invalid member ID!');
    redirect('admin/pages/member/index.php');
}
?>