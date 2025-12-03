<?php
/**
 * FILE: admin/pages/ruang/getAll.php
 * FUNCTION: Get all room data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RuanganController.php';

$controller = new RuanganController();

$data = $controller->getAll();

$roomList = [];
foreach ($data as $room) { 
    $status_text = 'Tidak Dikenal';
    if (isset($room['is_accessible'])) {
        if ((int)$room['is_accessible'] === 1) {
            $status_text = 'Available';
        } else if ((int)$room['is_accessible'] === 0) {
            $status_text = 'Unavailable'; 
        } else {
        }
    }
    
    $status_text = $room['is_accessible'] ?? 'Tidak Dikenal';

    $roomList[] = [
        'id_room' => $room['id_room'],
        'room_name' => $room['room_name'],
        'location' => $room['location'],
        'capacity' => $room['capacity'],
        'is_accessible' => $status_text,
        'image_room' => $room['image_room'] ? UPLOAD_URL . 'ruang/' . $room['image_room'] : null
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $roomList
]);
?>