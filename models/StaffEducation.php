<?php
/**
 * FILE: models/StaffCourse.php
 */

class StaffEducation {
    private $conn;
    private $table = 'staff_education'; // Sesuai gambar ERD

    public $id;
    public $staff_id;
    public $degree;
    public $major;
    public $institution;
    public $year_start;
    public $year_end;
    
    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua course milik staff tertentu
    public function getByStaffId($staff_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE staff_id = :staff_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':staff_id', $staff_id);
        $stmt->execute();
        return $stmt;
    }

    // Tambah Course
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (staff_id, degree, major, institution, year_start, year_end) 
                  VALUES (:staff_id, :degree, :major, :institution, :year_start, :year_end)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->degree = htmlspecialchars(strip_tags($this->degree));
        $this->major = htmlspecialchars(strip_tags($this->major));
        $this->institution = htmlspecialchars(strip_tags($this->institution));
        $this->year_start = htmlspecialchars(strip_tags($this->year_start));
        $this->year_end = htmlspecialchars(strip_tags($this->year_end));
        
        // Bind
        $stmt->bindParam(':staff_id', $this->staff_id);
        $stmt->bindParam(':degree', $this->degree);
        $stmt->bindParam(':major', $this->major);
        $stmt->bindParam(':institution', $this->institution);
        $stmt->bindParam(':year_start', $this->year_start);
        $stmt->bindParam(':year_end', $this->year_end);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Hapus Course
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>