<?php
class Roles {
    private $conn;
    private $table_name = "roles";

    public $id;
    public $role_name;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (role_name) VALUES (:role_name)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':role_name', $this->role_name);
        return $stmt->execute();
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . 
                 " SET role_name = :role_name WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':role_name', $this->role_name);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    // === AMBIL SEMUA ROLE ===
    public function getAllowedRoles() {
        $query = "SELECT id, role_name FROM " . $this->table_name . " ORDER BY role_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // === VALIDASI ROLE ===
    public function validateRole($role_id) {
        $query = "SELECT COUNT(*) FROM " . $this->table_name . " WHERE id=?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$role_id]);
        return $stmt->fetchColumn() > 0;
    }

    // Read One
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        $row = $stmt->fetch();
        $this->role_name = $row['role_name'];
    }
}
