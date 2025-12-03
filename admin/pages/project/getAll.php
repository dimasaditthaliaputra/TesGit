<?php
/**
 * FILE: admin/pages/project/getAll.php
 * FUNCTION: Get all project data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProjectController.php';

$controller = new ProjectController();

$data = $controller->getAll();

$projectList = [];
foreach ($data as $project) {
    $projectList[] = [
        'id' => $project['id'],
        'project_title' => $project['project_title'],
        'category' => $project['category'],
        'start_date' => $project['start_date'],
        'end_date' => $project['end_date'],
        'is_present' => $project['is_present'],
        'short_description' => $project['short_description']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $projectList
]);
?>