<?php
/**
 * FILE: admin/pages/galery/getAll.php
 * FUNCTION: Get all gallery data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$controller = new RoleController();

$data = $controller->getAll();

$rolesList = [];
foreach ($data as $roles) {
    $rolesList[] = [
        'id' => $roles['id'],
        'role_name' => $roles['role_name']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $rolesList
]);
?>