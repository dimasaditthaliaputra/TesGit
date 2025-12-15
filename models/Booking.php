<?php
/**
 * FILE: models/Booking.php
 * FUNCTION: Model for managing booking data and retrieving details
 */

class Booking {
    private $conn;
    private $table = 'booking';

    public $id;
    public $name;
    public $phone_number;
    public $institution;
    public $activity_name;
    public $room_id;
    public $date_start;
    public $time_start;
    public $date_end;
    public $time_end;
    public $document_file;
    public $booking_code;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all bookings
    public function readAll() {
        $query = "SELECT 
                    b.id,
                    b.name,
                    b.booking_code,
                    b.institution,
                    b.status,
                    lr.room_name,
                    (SELECT jsonb_agg(e.equipment_name ORDER BY e.equipment_name)
                     FROM detail_booking db
                     JOIN equipments e ON db.item_id = e.id
                     WHERE db.booking_id = b.id) AS equipment_list
                  FROM " . $this->table . " b
                  JOIN lab_rooms lr ON b.room_id = lr.id_room
                  ORDER BY b.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read one booking by ID
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->name = $row['name'];
            $this->phone_number = $row['phone_number'];
            $this->institution = $row['institution'];
            $this->activity_name = $row['activity_name'];
            $this->room_id = $row['room_id'];
            $this->date_start = $row['date_start'];
            $this->time_start = $row['time_start'];
            $this->date_end = $row['date_end'];
            $this->time_end = $row['time_end'];
            $this->document_file = $row['document_file'];
            $this->booking_code = $row['booking_code'];
            $this->status = $row['status'];
            return true;
        }
        return false;
    }

    // Get detailed booking info using PostgreSQL function
    public function getDetailsByCode($booking_code) {
        // We use the function created in the database
        $query = "SELECT * FROM get_booking_details_by_code(:booking_code)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':booking_code', $booking_code);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Update booking status
    public function updateStatus($new_status) {
        $query = "UPDATE " . $this->table . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Sanitize and bind
        $this->id = htmlspecialchars(strip_tags($this->id));
        $new_status = htmlspecialchars(strip_tags($new_status));
        
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':status', $new_status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>