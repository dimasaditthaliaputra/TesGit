<?php

/**
 * FILE: admin/pages/image/getAll.php
 * FUNCTION: Get all image data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ImageController.php';

$controller = new ImageController();

$data = $controller->getAll();
$imageList = [];

foreach ($data as $image) {
    $preview = '';

    if ($image['image_name'] && file_exists(UPLOAD_DIR . 'gallery/image/' . $image['image_name'])) {
        $photo = '<img src="' . UPLOAD_URL . 'gallery/image/' . $image['image_name'] . '" 
             alt="' . htmlspecialchars($image['title']) . '" 
             class="img-thumbnail"
             style="width:120px;height:120px;object-fit:cover;">
    ';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex mx-auto align-items-center justify-content-center" 
             style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-user fa-2x"></i>
        </div>
    ';
    }

    $imageList[] = [
        'id' => $image['id'],
        'title' => htmlspecialchars($image['title']),
        'description' => substr(strip_tags($image['description']), 0, 100) . '...',
        'image' => $photo,
        'upload_date' => date('d M Y H:i', strtotime($image['upload_date'])),
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'data' => $imageList
]);
