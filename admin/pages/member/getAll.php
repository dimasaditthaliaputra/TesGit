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
    if ($member['profile_image'] && file_exists(UPLOAD_DIR . 'member/' . $member['profile_image'])) {
        $photo = '<img src="' . UPLOAD_URL . 'member/' . $member  ['profile_image'] . '" 
             alt="' . htmlspecialchars($member ['name']) . '" 
             class="img-thumbnail"
             style="width:60px;height:60px;object-fit:cover;">
    ';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
             style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-user fa-2x"></i>
        </div>
    ';
    }

    // Combining name and email for display in one column
    $name_and_email = '
    <div>
        <strong>' . htmlspecialchars($member['name']) . '</strong><br>
        <small class="text-white badge bg-info">' . htmlspecialchars($member['email']) . '</small>
    </div>
    ';

    $memberList[] = [
        'id' => $member['id'],
        'name' => $name_and_email,
        'phone' => $member['phone'],
        'status' => $member['status'],
        'join_date' => date('d F Y', strtotime($member['join_date'])),
        'profile_image' => $photo
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $memberList
]);
?>