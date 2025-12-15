<?php
/**
 * FILE: admin/pages/booking/getAll.php
 * FUNCTION: API endpoint to get all booking data for DataTable
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BookingController.php';

header('Content-Type: application/json');

$controller = new BookingController();
$stmt = $controller->getAll();
$data = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    // Note: 'equipment_list' is already in JSONB format from the model/DB, 
    // DataTables will handle it as a string in the 'row' object.
    $data[] = $row;
}

echo json_encode([
    'data' => $data,
    'recordsTotal' => count($data),
    'recordsFiltered' => count($data)
]);
?>