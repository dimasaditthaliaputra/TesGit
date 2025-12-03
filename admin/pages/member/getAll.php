
<?php
/**
 * FILE: admin/pages/member/getAll.php
 * FUNCTION: Get all member data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberController.php';

$controller = new MemberController();

$data = $controller->getAll();

$memberList = [];
foreach ($data as $member) {
    $memberList[] = [
        'id' => $member['id'],
        'name' => $member['name'],
        'email' => $member['email'],
        'phone' => $member['phone'],
        'status' => $member['status'],
        'join_date' => $member['join_date'],
        'profile_image' => $member['profile_image'] ? UPLOAD_URL . 'member/' . $member['profile_image'] : null
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $memberList
]);
?>