<?php
/**
 * FILE: models/StaffCourse.php
 */

class StaffPublication {
    private $conn;
    private $table = 'staff_publications'; // Sesuai gambar ERD

    public $id;
    public $staff_id;
    public $title;
    public $year;
    public $citations;
    public $url;
    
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
                  (staff_id, title, year, citations, url) 
                  VALUES (:staff_id, :title, :year, :citations, :url)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->year = htmlspecialchars(strip_tags($this->year));
        $this->citations = htmlspecialchars(strip_tags($this->citations));
        $this->url = htmlspecialchars(strip_tags($this->url));
        
        // Bind
        $stmt->bindParam(':staff_id', $this->staff_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':year', $this->year);
        $stmt->bindParam(':citations', $this->citations);
        $stmt->bindParam(':url', $this->url);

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