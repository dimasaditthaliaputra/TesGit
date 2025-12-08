<?php
/**
 * FILE: admin/pages/galery/getAll.php
 * FUNCTION: Get all gallery data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/UsersController.php';

$controller = new UsersController();

$data = $controller->getAll();

$usersList = [];
foreach ($data as $users) {
    $usersList[] = [
        'id' => $users['id'],
        'username' => $users['username'],
        'password' => $users['password'],
        'email' => $users['email'],
        'role_name' => $users['role_name'],
        'member_name' => $users['member_name']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $usersList
]);
?>