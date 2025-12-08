<?php
/**
 * FILE: admin/pages/galery/getAll.php
 * FUNCTION: Get all gallery data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/GaleryController.php';

$controller = new GaleryController();

$data = $controller->getAll();

$galleryList = [];
foreach ($data as $gallery) {
    $galleryList[] = [
        'id' => $gallery['id'],
        'title' => $gallery['title'],
        'media_name' => $gallery['media_name'],
        'description' => substr(strip_tags($gallery['description']), 0, 100) . '...',
        'upload_date' => date('d F Y H:i', strtotime($gallery['upload_date'])),
        'media_type' => $gallery['media_type'] ? UPLOAD_URL . 'galery/' . $gallery['media_type'] : null
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $galleryList
]);
?>