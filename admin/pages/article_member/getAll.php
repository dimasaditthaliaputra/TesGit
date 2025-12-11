<?php
/**
 * FILE: admin/pages/article_member/getAll.php
 * FUNCTION: Get all Article Project Member data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ArticleProjectMemberController.php';

$controller = new ArticleProjectMemberController();

$data = $controller->getAll();

$articleList = [];
foreach ($data as $article) {
    $articleList[] = [
        'id' => $article['id'],
        'title' => htmlspecialchars($article['title']),
        'project_name' => htmlspecialchars($article['project_name']),
        'member_name' => htmlspecialchars($article['member_name']),
        'year' => htmlspecialchars($article['year'])
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $articleList
]);
?>