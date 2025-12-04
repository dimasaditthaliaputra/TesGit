<?php
/**
 * FILE: models/Staff.php
 * FUNGSI: Model untuk mengelola data staff
 */

class Alat {
    private $conn;
    private $table = 'equipments';

    public $id;
    public $equipment_name;
    public $description;
    public $image_name;
    public $manufacture_year;
    public $condition;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (equipment_name, description, image_name, manufacture_year, condition) 
                  VALUES (:equipment_name, :description, :image_name, :manufacture_year, :condition) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->equipment_name = htmlspecialchars(strip_tags($this->equipment_name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->image_name = htmlspecialchars(strip_tags($this->image_name));
        $this->manufacture_year = htmlspecialchars(strip_tags($this->manufacture_year));
        $this->condition = htmlspecialchars(strip_tags($this->condition));

        // Bind values
        $stmt->bindParam(':equipment_name', $this->equipment_name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':image_name', $this->image_name);
        $stmt->bindParam(':manufacture_year', $this->manufacture_year);
        $stmt->bindParam(':condition', $this->condition);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY equipment_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read all with pagination
    public function readPaginated($limit, $offset) {
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY id DESC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // Count all
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Read one
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->equipment_name = $row['equipment_name'];
            $this->description = $row['description'];
            $this->image_name = $row['image_name'];
            $this->manufacture_year = $row['manufacture_year'];
            $this->condition = $row['condition'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET equipment_name = :equipment_name,
                  description = :description,
                      image_name = :image_name,
                      manufacture_year = :manufacture_year,
                      condition = :condition
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->equipment_name = htmlspecialchars(strip_tags($this->equipment_name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->image_name = htmlspecialchars(strip_tags($this->image_name));
        $this->manufacture_year = htmlspecialchars(strip_tags($this->manufacture_year));
        $this->condition = htmlspecialchars(strip_tags($this->condition));

        // Bind values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':equipment_name', $this->equipment_name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':image_name', $this->image_name);
        $stmt->bindParam(':manufacture_year', $this->manufacture_year);
        $stmt->bindParam(':condition', $this->condition);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete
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

    // Search
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE equipment_name ILIKE :keyword 
                     OR description ILIKE :keyword
                  ORDER BY id DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>