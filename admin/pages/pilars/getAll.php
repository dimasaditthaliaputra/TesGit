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
    if ($pillars['icon_image'] && file_exists(UPLOAD_DIR . 'pillars/' . $pillars    ['icon_image'])) {
        $photo = '<img src="' . UPLOAD_URL . 'pillars/' . $pillars  ['icon_image'] . '" 
             alt="' . htmlspecialchars($pillars ['title']) . '" 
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

    $pillarsList[] = [
        'id' => $pillars['id'],
        'title' => $pillars['title'],
        'description' => substr(strip_tags($pillars['description']), 0, 100) . '...',
        'icon_image' => $photo
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $pillarsList
]);
?>