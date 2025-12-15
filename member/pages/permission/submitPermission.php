<?php
// FILE: member/pages/permission/submitPermission.php

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PermissionController.php';
require_once __DIR__ . '/../../../helpers/functions.php';

$member_id = $_SESSION['member_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new PermissionController();
    $controller->submitPermission($member_id);
} else {
    redirect('member/pages/permission/index.php?error=Invalid access method.');
}
?>