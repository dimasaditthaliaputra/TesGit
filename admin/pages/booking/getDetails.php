<?php
/**
 * FILE: admin/pages/booking/getDetails.php
 * FUNCTION: API endpoint to get one booking detail by code
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BookingController.php';

header('Content-Type: application/json');

$controller = new BookingController();
$booking_code = isset($_GET['code']) ? sanitize($_GET['code']) : '';

if (empty($booking_code)) {
    echo json_encode(['success' => false, 'message' => 'Booking code is missing.']);
    exit;
}

$details = $controller->getDetailsByCode($booking_code);

if ($details) {
    echo json_encode(['success' => true, 'data' => $details]);
} else {
    echo json_encode(['success' => false, 'message' => 'Booking details not found.']);
}
?>