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
     if ($facility['image_facility'] && file_exists(UPLOAD_DIR . 'faci$facility/' . $facility    ['image_facility'])) {
        $photo = '<img src="' . UPLOAD_URL . 'faci$facility/' . $facility  ['image_facility'] . '" 
             alt="' . htmlspecialchars($facility ['title']) . '" 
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

    $facilitiesList[] = [
        'id_facility' => $facility['id_facility'],
        'facility_name' => $facility['facility_name'],
        'description' => substr(strip_tags($facility['description']), 0, 100) . '...',
        'quantity' => $facility['quantity'],
        'image_facility' => $photo
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $facilitiesList
]);
?>