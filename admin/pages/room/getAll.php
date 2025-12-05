<?php

/**
 * FILE: admin/pages/room/getAll.php
 * FUNCTION: Get all room data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RuanganController.php';

$controller = new RuanganController();

$data = $controller->getAll();

$roomList = [];
foreach ($data as $room) {
     if ($room['image_room'] && file_exists(UPLOAD_DIR . 'room/' . $room ['image_room'])) {
        $photo = '<img src="' . UPLOAD_URL . 'room/' . $room  ['image_room'] . '" 
             alt="' . htmlspecialchars($room ['room_name']) . '" 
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

    $roomList[] = [
        'id_room' => $room['id_room'],
        'room_name' => $room['room_name'],
        'location' => $room['location'],
        'capacity' => $room['capacity'],
        'is_accessible' => $room['is_accessible'],
        'image_room' => $photo
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $roomList
]);
