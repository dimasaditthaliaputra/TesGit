<?php
/**
 * FILE: admin/pages/booking/updateStatus.php
 * FUNCTION: API endpoint to update booking status
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BookingController.php';
require_once __DIR__ . '/../../../helpers/functions.php'; // For sanitize

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$status = isset($_POST['status']) ? sanitize($_POST['status']) : '';

if ($id <= 0 || empty($status)) {
    echo json_encode(['success' => false, 'message' => 'Missing ID or Status.']);
    exit;
}

$controller = new BookingController();

// Status update logic is in the controller
if ($controller->updateStatus($id, $status)) {
    echo json_encode(['success' => true, 'message' => 'Status updated successfully!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update status.']);
}
?>