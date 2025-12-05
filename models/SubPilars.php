<?php
/**
 * FILE: models/SubPilars.php
 * FUNGSI: Model untuk mengelola data sub_pilar
 */

class SubPilars {
    private $conn;
    private $table = 'sub_pilar';

    // Properti sesuai database
    public $id;
    public $pilar_id;
    public $name;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (pilar_id, name) 
                  VALUES (:pilar_id, :name) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        $this->pilar_id = htmlspecialchars(strip_tags($this->pilar_id));
        $this->name = htmlspecialchars(strip_tags($this->name));

        $stmt->bindParam(':pilar_id', $this->pilar_id);
        $stmt->bindParam(':name', $this->name);

        if ($stmt->execute()) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    public function readAll() {
        $query = "SELECT * FROM get_sub_pilar_details()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->pilar_id = $row['pilar_id'];
            $this->name = $row['name'];
            return true;
        }

        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET pilar_id = :pilar_id,
                      name = :name
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->pilar_id = htmlspecialchars(strip_tags($this->pilar_id));
        $this->name = htmlspecialchars(strip_tags($this->name));

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':pilar_id', $this->pilar_id);
        $stmt->bindParam(':name', $this->name);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
