<?php
/**
 * FILE: admin/pages/facilities/getAll.php
 * FUNCTION: Get all facilities data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContentController.php';

$controller = new ContentController();

$data = $controller->getAll();

$facilitiesList = [];
foreach ($data as $facility) {
    $facilitiesList[] = [
        'content_title' => $facility['content_title'],
        'content_key' => $facility['content_key'],
        'content_description' => substr(strip_tags($facility['content_description']), 0, 100) . '...',
        'last_updated' => date('d F Y H:i', strtotime($facility['last_updated']))
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $facilitiesList
]);
?>