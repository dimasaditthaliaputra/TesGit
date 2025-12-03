<?php
/**
 * FILE: admin/pages/news/getAll.php
 * FUNCTION: Get all news data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/NewsController.php';

$controller = new NewsController();

$data = $controller->getAll();

$newsList = [];
foreach ($data as $news) {
    $newsList[] = [
        'id' => $news['id'],
        'title' => $news['title'],
        'content' => substr(strip_tags($news['content']), 0, 100) . '...',
        'image_name' => $news['image_name'] ? UPLOAD_URL . 'news/' . $news['image_name'] : null,
        'publish_date' => $news['publish_date'],
        'is_publish' => $news['is_publish'],
        'created_by_name' => isset($news['created_by_name']) ? $news['created_by_name'] : 'Unknown'
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $newsList
]);
?>