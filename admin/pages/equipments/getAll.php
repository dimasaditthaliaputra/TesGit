<?php

/**
 * FILE: admin/pages/facilities/getAll.php
 * FUNCTION: Get all facilities data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/EquipmentsController.php';

$controller = new EquipmentsController();

$data = $controller->getAll();

$equipList = [];
foreach ($data as $item) {
    if ($item['image_name'] && file_exists(UPLOAD_DIR . 'equipments/' . $item['image_name'])) {
        $photo = '<img src="' . UPLOAD_URL . 'equipments/' . $item['image_name'] . '" 
             alt="' . htmlspecialchars($item['equipment_name']) . '" 
             class="img-thumbnail"
             style="width:60px;height:60px;object-fit:cover;">
    ';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
             style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-user fa-2x"></i>
        </div>
    ';
    }

    $equipList[] = [
        'id' => $item['id'],
        'photo' => $photo,
        'equipment_name' => $item['equipment_name'],
        'description' => $item['description'],
        'manufacture_year' => $item['manufacture_year'],
        'image_name' => $photo,
        'status' => $item['status'],
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $equipList
]);
