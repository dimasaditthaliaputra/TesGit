<?php

/**
 * FILE: models/StaffCourse.php
 */

class StaffSosmed
{
    private $conn;
    private $table = 'staff_social_media'; // Sesuai gambar ERD

    public $id;
    public $staff_id;
    public $platform;
    public $url;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function readAll($staff_id)
    {
        $query = "SELECT * FROM {$this->table} WHERE staff_id = :staff_id ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':staff_id', $staff_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC); // <-- FIX RETURN DATA
    }

    // Ambil semua course milik staff tertentu
    public function getByStaffId($staff_id)
    {
        $query = "SELECT * FROM {$this->table} WHERE staff_id = :staff_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':staff_id', $staff_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // <-- biar konsisten, return array juga
    }

    // Tambah Course
    public function create()
    {
        $query = "INSERT INTO " . $this->table . " 
                  (staff_id, platform, url) 
                  VALUES (:staff_id, :platform, :url)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->platform = htmlspecialchars(strip_tags($this->platform));
        $this->url = htmlspecialchars(strip_tags($this->url));

        // Bind
        $stmt->bindParam(':staff_id', $this->staff_id);
        $stmt->bindParam(':platform', $this->platform);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Hapus Course
    public function delete($id)
    {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
