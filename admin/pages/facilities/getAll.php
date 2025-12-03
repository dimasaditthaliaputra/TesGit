<?php
/**
 * FILE: admin/pages/facilities/getAll.php
 * FUNCTION: Get all facilities data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/FacilitiesController.php';

$controller = new FacilitiesController();

$data = $controller->getAll();

$facilitiesList = [];
foreach ($data as $facility) {
    $facilitiesList[] = [
        'id_facility' => $facility['id_facility'],
        'facility_name' => $facility['facility_name'],
        'description' => substr(strip_tags($facility['description']), 0, 100) . '...',
        'quantity' => $facility['quantity'],
        'image_facility' => $facility['image_facility'] ? UPLOAD_URL . 'facility/' . $facility['image_facility'] : null
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $facilitiesList
]);
?>