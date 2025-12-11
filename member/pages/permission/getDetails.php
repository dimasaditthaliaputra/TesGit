<?php
// FILE: member/pages/permission/getDetails.php (API endpoint untuk detail modal)

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PermissionController.php';
require_once __DIR__ . '/../../../helpers/functions.php';

header('Content-Type: application/json');

$controller = new PermissionController();

// Menggunakan ID anggota sesi untuk keamanan
$member_id = $_SESSION['member_id'] ?? 1;

$details = $controller->getPermissionDetails($member_id);

if ($details) {
    echo json_encode(['success' => true, 'data' => $details]);
} else {
    echo json_encode(['success' => false, 'message' => 'Permission details not found.']);
}
?>