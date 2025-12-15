<?php
// FILE: member/pages/permission/getDetails.php (API endpoint untuk detail modal dan DataTables)

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PermissionController.php';
require_once __DIR__ . '/../../../helpers/functions.php';

header('Content-Type: application/json');

$controller = new PermissionController();

// Menggunakan ID anggota sesi untuk keamanan.
$member_id = $_SESSION['member_id'] ?? null; 

if (!$member_id) {
    // Jika tidak ada member_id, anggap request tidak valid atau unauthenticated
    http_response_code(401); 
    echo json_encode(['success' => false, 'message' => 'Unauthenticated access.']);
    exit();
}

// Mendapatkan action dan ID dari GET request
$action = sanitize($_GET['action'] ?? ''); 
$permission_id = sanitize($_GET['id'] ?? null);

if ($action === 'getAll') {
    // 1. Permintaan DataTables (Memuat semua log untuk member ini)
    $data = $controller->getAllPermissionsByMemberId($member_id); 
    
    // DataTables mengharapkan format {'data': [...]}
    echo json_encode(['data' => $data ?? []]);
    
} elseif ($permission_id && $action === 'getOne') {
    // 2. Permintaan Modal Detail (Memuat satu log berdasarkan ID)
    // Memanggil method yang telah diperbaiki di controller
    $details = $controller->getSinglePermissionDetails($permission_id, $member_id); 

    if ($details) {
        // Respons untuk AJAX modal detail. Data dikemas dalam array agar konsisten 
        // dengan asumsi response.data[0] di logPermission.php.
        echo json_encode(['success' => true, 'data' => [$details]]); 
    } else {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Permission details not found for this ID or Member.']);
    }
    
} else {
    // Respons jika action atau ID tidak valid
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid request parameters.']);
}
?>