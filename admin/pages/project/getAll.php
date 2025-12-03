<?php
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProjectController.php';

$controller = new ProjectController();
$data = $controller->getAll(); 

// Data sudah dalam bentuk array asosiatif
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
        // Tidak perlu mengirim gambar_project di sini karena tidak ditampilkan
    ];
}

header('Content-Type: application/json');

// Format JSON yang diharapkan DataTables
echo json_encode([
    'data' => $projectList
]);
?>