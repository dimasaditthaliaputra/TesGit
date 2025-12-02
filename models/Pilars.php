<?php
/**
 * FILE: models/Staff.php
 * FUNGSI: Model untuk mengelola data staff
 */

class Pilars {
    private $conn;
    private $table = 'pilar';

    public $id;
    public $title;
    public $icon_image;
    public $description;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllPilars() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Mengembalikan array untuk looping
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (title, icon_image, description) 
                  VALUES (:title, :icon_image, :description) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->icon_image = htmlspecialchars(strip_tags($this->icon_image));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // Bind values
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':icon_image', $this->icon_image);
        $stmt->bindParam(':description', $this->description);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id DESC";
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
            $this->title = $row['title'];
            $this->icon_image = $row['icon_image'];
            $this->description = $row['description'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title,
                      icon_image = :icon_image,
                      description = :description
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->icon_image = htmlspecialchars(strip_tags($this->icon_image));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // Bind values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':icon_image', $this->icon_image);
        $stmt->bindParam(':description', $this->description);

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
                  WHERE title ILIKE :keyword 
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