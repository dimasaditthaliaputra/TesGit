<?php
/**
 * FILE: admin/pages/publish_articles/getAll.php
 * FUNCTION: Get all publish articles data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PublishArticlesController.php';

// Inisialisasi Controller
$controller = new PublishArticlesController();

$data = $controller->getAll();

$articleList = [];

foreach ($data as $row) {
    $articleList[] = [
        'id'            => $row['id'],
        'project_title' => $row['project_title'],
        'title'         => $row['title'],
        'year'          => $row['year']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $articleList
]);
?>