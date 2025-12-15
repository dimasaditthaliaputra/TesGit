<?php
/**
 * FILE: models/AttendanceSetting.php
 * PURPOSE: Model for managing Attendance Settings data (single row, ID=1).
 */

class AttendanceSetting {
    private $conn;
    private $table = 'attendance_settings';
    
    // Properti sesuai kolom tabel
    public $id = 1; // Default ID untuk setting
    public $clock_in_start_time;
    public $clock_in_end_time;
    public $clock_out_start_time;
    public $updated_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ ONE (Selalu ambil ID=1)
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = 1 LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->clock_in_start_time = $row['clock_in_start_time'];
            $this->clock_in_end_time = $row['clock_in_end_time'];
            $this->clock_out_start_time = $row['clock_out_start_time'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        return false;
    }

    // UPDATE (Selalu update ID=1)
    public function update() {
        // Karena ini PostgreSQL, kita gunakan RETURNING updated_at
        $query = "UPDATE " . $this->table . " 
                  SET clock_in_start_time = :cist,
                      clock_in_end_time = :ciet,
                      clock_out_start_time = :cost,
                      updated_at = :updated_at 
                  WHERE id = 1
                  RETURNING updated_at";

        $stmt = $this->conn->prepare($query);

        // Bind values
        $stmt->bindParam(':cist', $this->clock_in_start_time);
        $stmt->bindParam(':ciet', $this->clock_in_end_time);
        $stmt->bindParam(':cost', $this->clock_out_start_time);
        $stmt->bindParam(':updated_at', date('Y-m-d H:i:s'));
        
        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->updated_at = $row['updated_at'];
            return true;
        }

        // Error logging (Uncomment for debugging)
        // error_log("AttendanceSetting UPDATE failed: " . json_encode($stmt->errorInfo()));
        return false;
    }
    
    // Opsional: Initialization (Jika row ID=1 belum ada)
    public function initialize() {
        if (!$this->readOne()) {
            $query = "INSERT INTO " . $this->table . " 
                      (id, clock_in_start_time, clock_in_end_time, clock_out_start_time) 
                      VALUES (1, '07:00:00', '09:00:00', '15:00:00')";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute();
        }
        return true;
    }
}
?>