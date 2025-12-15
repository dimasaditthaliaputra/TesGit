<?php
/**
 * FILE: models/StaffCourse.php
 */

class StaffCourse {
    private $conn;
    private $table = 'staff_course'; // Sesuai gambar ERD

    public $id;
    public $staff_id;
    public $course_name;
    public $semester;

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
                  (staff_id, course_name, semester) 
                  VALUES (:staff_id, :course_name, :semester)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->course_name = htmlspecialchars(strip_tags($this->course_name));
        $this->semester = htmlspecialchars(strip_tags($this->semester));

        // Bind
        $stmt->bindParam(':staff_id', $this->staff_id);
        $stmt->bindParam(':course_name', $this->course_name);
        $stmt->bindParam(':semester', $this->semester);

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