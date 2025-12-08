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
    if ($news['image_name'] && file_exists(UPLOAD_DIR . 'news/' . $news['image_name'])) {
        $photo = '<div class="d-flex justify-content-center align-items-center" style="height:60px;">
                  <img src="' . UPLOAD_URL . 'news/' . $news['image_name'] . '" 
                       alt="' . htmlspecialchars($news['title']) . '" 
                       class="img-thumbnail" 
                       style="width:60px;height:60px;object-fit:cover;">
              </div>';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
             style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-user fa-2x"></i>
        </div>
    ';
    }

    $newsList[] = [
        'id' => $news['id'],
        'title' => $news['title'],
        'content' => substr(strip_tags($news['content']), 0, 100) . '...',
        'image_name' => $photo,
        'publish_date' => date('d F Y', strtotime($news['publish_date'])),
        'is_publish' => $news['is_publish'],
        'created_by_name' => isset($news['created_by_name']) ? $news['created_by_name'] : 'Unknown'
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $newsList
]);
