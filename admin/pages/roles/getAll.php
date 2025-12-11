<?php
/**
 * FILE: admin/pages/roles/getAll.php
 * FUNCTION: Get all roles data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RoleController.php';

$controller = new RoleController();

// readAll() di model Roles mengembalikan PDOStatement
$stmt = $controller->getAll();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$rolesList = [];
foreach ($data as $role) {
    $rolesList[] = [
        'id' => $role['id'],
        'role_name' => $role['role_name']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $rolesList
]);
?>