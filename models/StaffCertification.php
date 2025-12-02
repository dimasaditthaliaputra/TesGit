<?php
/**
 * FILE: models/StaffCertification.php
 */

class StaffCertification {
    private $conn;
    private $table = 'staff_certification'; // Sesuai gambar ERD

    public $id;
    public $staff_id;
    public $certificate_name;
    public $issuer;
    public $year;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil semua sertifikat milik staff tertentu
    public function getByStaffId($staff_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE staff_id = :staff_id ORDER BY year DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':staff_id', $staff_id);
        $stmt->execute();
        return $stmt;
    }

    // Create Sertifikat
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (staff_id, certificate_name, issuer, year) 
                  VALUES (:staff_id, :certificate_name, :issuer, :year)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->certificate_name = htmlspecialchars(strip_tags($this->certificate_name));
        $this->issuer = htmlspecialchars(strip_tags($this->issuer));
        $this->year = htmlspecialchars(strip_tags($this->year));

        // Bind
        $stmt->bindParam(':staff_id', $this->staff_id);
        $stmt->bindParam(':certificate_name', $this->certificate_name);
        $stmt->bindParam(':issuer', $this->issuer);
        $stmt->bindParam(':year', $this->year);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete Sertifikat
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