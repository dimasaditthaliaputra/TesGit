<?php

/**
 * FILE: admin/pages/room/getAll.php
 * FUNCTION: Get all room data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/StaffController.php';

$controller = new StaffController();

$data = $controller->getAll();
$staffList = [];
foreach ($data as $staff) {
    if ($staff['profile_image'] && file_exists(UPLOAD_DIR . 'staff/' . $staff['profile_image'])) {
        $photo = '<img src="' . UPLOAD_URL . 'staff/' . $staff['profile_image'] . '" 
                 alt="' . htmlspecialchars($staff['name']) . '" 
                 class="img-thumbnail" 
                 style="width:60px;height:60px;object-fit:cover;">';
    } else {
        $photo = '<div class="bg-secondary text-white mx-auto d-flex align-items-center justify-content-center" 
                 style="width:60px;height:60px;border-radius:4px;">
                 <i class="fas fa-user fa-2x"></i>
              </div>';
    }

    $name = '
    <div>
        <strong>' . $staff['name'] . '</strong><br>
        <span class="badge bg-primary mt-1 d-inline-block text-white">' . $staff['position'] . '</span>
    </div>
    ';

    $staffList[] = [
        'id' => $staff['id'],
        'photo' => $photo,
        'name' => $name,
        'nip' => $staff['nip'],
        'nidn' => $staff['nidn'],
        'email' => $staff['email']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $staffList
]);
