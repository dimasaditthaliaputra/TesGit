<?php
/**
 * FILE: admin/pages/pilar/getAll.php
 * FUNCTION: Get all pilar data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PilarController.php';

$controller = new PilarController();

$data = $controller->getAll();

$pilarList = [];
foreach ($data as $pilar) {
    if ($pilar['icon_image'] && file_exists(UPLOAD_DIR . 'pilar/' . $pilar ['icon_image'])) {
        $photo = '<img src="' . UPLOAD_URL . 'pilar/' . $pilar ['icon_image'] . '" 
             alt="' . htmlspecialchars($pilar ['title']) . '" 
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

    $pilarList[] = [
        'id' => $pilar['id'],
        'title' => $pilar['title'],
        // Truncate description for table display
        'description' => substr(strip_tags($pilar['description']), 0, 100) . '...',
        'icon_image' => $photo
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $pilarList
]);
?>