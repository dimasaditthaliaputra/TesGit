<?php
/**
 * FILE: member/pages/absence/getAll.php
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AbsenceController.php';

// Session check
$member_id = $_SESSION['member_id'] ?? null;

$controller = new AbsenceController();
$data = $controller->getLog($member_id);

header('Content-Type: application/json');
echo json_encode(['data' => $data]);
?>