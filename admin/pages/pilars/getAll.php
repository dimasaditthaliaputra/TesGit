<?php
/**
 * FILE: admin/pages/pilars/getAll.php
 * FUNCTION: Get all pillars data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PillarsController.php';

$controller = new PillarsController();

$data = $controller->getAll();

$pillarsList = [];
foreach ($data as $pillars) {
    $pillarsList[] = [
        'id' => $pillars['id'],
        'title' => $pillars['title'],
        'description' => substr(strip_tags($pillars['description']), 0, 100) . '...',
        'icon_image' => $pillars['icon_image'] ? UPLOAD_URL . 'pillars/' . $pillars['icon_image'] : null
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $pillarsList
]);
?>