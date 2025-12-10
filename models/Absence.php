<?php
/**
 * FILE: models/Absence.php
 */

class Absence {
    private $conn;
    private $table = "absence";
    private $settings_table = "attendance_settings";

    public $lab_member_id;
    public $date_presence;
    public $time_presence;
    public $presence_type;
    public $presence_status;
    public $photo_path;
    public $latitude;
    public $longitude;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get Attendance Settings
    public function getSettings() {
        $query = "SELECT * FROM " . $this->settings_table . " ORDER BY id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Check if member has already performed an action today
    public function getTodayEntry($member_id, $type) {
        $today = date('Y-m-d');
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE lab_member_id = :mid 
                  AND date_presence = :date 
                  AND presence_type = :type 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mid', $member_id);
        $stmt->bindParam(':date', $today);
        $stmt->bindParam(':type', $type);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create Absence Record
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (lab_member_id, date_presence, time_presence, presence_type, presence_status, photo_path, latitude, longitude) 
                  VALUES 
                  (:mid, :date, :time, :type, :status, :photo, :lat, :long)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':mid', $this->lab_member_id);
        $stmt->bindParam(':date', $this->date_presence);
        $stmt->bindParam(':time', $this->time_presence);
        $stmt->bindParam(':type', $this->presence_type);
        $stmt->bindParam(':status', $this->presence_status);
        $stmt->bindParam(':photo', $this->photo_path);
        $stmt->bindParam(':lat', $this->latitude);
        $stmt->bindParam(':long', $this->longitude);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read Log for specific member (Using View)
    public function readLogByMember($member_id) {
        $query = "SELECT * FROM view_daily_attendance 
                  WHERE member_id = :mid 
                  ORDER BY attendance_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mid', $member_id);
        $stmt->execute();
        return $stmt;
    }
}
?>