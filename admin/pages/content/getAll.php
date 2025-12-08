<?php
/**
 * FILE: admin/pages/content/getAll.php
 * FUNCTION: Get all content data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContentController.php';



$controller = new ContentController();

$data = $controller->getAll();

$contentList = [];
foreach ($data as $content) {
    if ($content['image_path'] && file_exists(UPLOAD_DIR . 'content/' . $content['image_path'])) {
        $photo = '<img src="' . UPLOAD_URL . 'content/' . $content['image_path'] . '" 
             alt="' . htmlspecialchars($content['content_title']) . '" 
             class="img-thumbnail"
             style="width:60px;height:60px;object-fit:cover;">
    ';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
             style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-file-image fa-2x"></i>
        </div>
    ';
    }
    $contentList[] = [
        'id_content' => $content['id_content'],
        'content_title' => $content['content_title'],
        'content_key' => $content['content_key'],
        'content_description' => substr(strip_tags($content['content_description']), 0, 100) . '...',
        'image_path' => $photo,
        'last_updated' => date('d F Y H:i', strtotime($content['last_updated'])) // Displaying the database-set timestamp
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $contentList
]);
?>