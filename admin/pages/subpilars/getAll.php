<?php
/**
 * FILE: admin/pages/pilars/getAll.php
 * FUNCTION: Get all pillars data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/SubPillarsController.php';

$controller = new SubPillarsController();

$data = $controller->getAll();

$pillarsList = [];
foreach ($data as $pillars) {
    $pillarsList[] = [
        'id' => $pillars['id'],
        'pilar_title' => $pillars['pilar_title'],
        'sub_pilar_name' => $pillars['sub_pilar_name'],
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $pillarsList
]);
?>