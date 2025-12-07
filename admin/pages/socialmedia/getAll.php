<?php
/**
 * FILE: admin/pages/socialmedia/getAll.php
 * FUNCTION: Get all social media data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/SocialMediaController.php';

$controller = new SocialMediaController();

$data = $controller->getAll();

$socialmediaList = [];
foreach ($data as $socialmedia) {
    if ($socialmedia['image'] && file_exists(UPLOAD_DIR . 'socialmedia/' . $socialmedia 
    ['image'])) {
        $photo = '<img src="' . UPLOAD_URL . 'socialmedia/' . $socialmedia ['image'] . '" 
             alt="' . htmlspecialchars($socialmedia ['name']) . '" 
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

    $socialmediaList[] = [
        'id' => $socialmedia['id'],
        'name' => $socialmedia['name'],
        'icon' => $socialmedia['icon'],
        'image' => $photo
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $socialmediaList
]);
?>