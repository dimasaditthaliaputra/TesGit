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
    $roomList[] = [
        'id_room' => $room['id_room'],
        'room_name' => $room['room_name'],
        'location' => $room['location'],
        'capacity' => $room['capacity'],
        'is_accessible' => $room['is_accessible'],
        'image_room' => $room['image_room'] ? UPLOAD_URL . 'ruang/' . $room['image_room'] : null
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $roomList
]);
?>