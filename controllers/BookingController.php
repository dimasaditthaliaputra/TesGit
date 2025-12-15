<?php
/**
 * FILE: controllers/BookingController.php
 * FUNCTION: Controller for handling CRUD operations for booking data
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../helpers/functions.php';

class BookingController {
    private $db;
    private $booking;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->booking = new Booking($this->db);
    }

    // Get all bookings for DataTable
    public function getAll() {
        return $this->booking->readAll();
    }

    // Get one booking details by its code
    public function getDetailsByCode($booking_code) {
        return $this->booking->getDetailsByCode($booking_code);
    }

    // Handle Status Update
    public function updateStatus($id, $new_status) {
        $this->booking->id = $id;

        if (!$this->booking->readOne()) {
            setFlashMessage('danger', 'Booking data not found!');
            redirect('admin/pages/booking/index.php');
            return false;
        }

        if ($this->booking->updateStatus($new_status)) {
            setFlashMessage('success', 'Booking status updated successfully!');
            return true;
        } else {
            setFlashMessage('danger', 'Failed to update booking status!');
            return false;
        }
    }
}
?>