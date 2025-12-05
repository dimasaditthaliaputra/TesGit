<?php
/**
 * FILE: models/SocialMedia.php
 * FUNGSI: Model untuk mengelola data social media
 */

class SocialMedia {
    private $conn;
    private $table = 'social_media_platform';

    public $id;
    public $name;
    public $icon;
    public $image;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllSocial() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Mengembalikan array untuk looping
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (name, icon, image) 
                  VALUES (:name, :icon, :image) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        $this->image = htmlspecialchars(strip_tags($this->image));
        

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':icon', $this->icon);
        $stmt->bindParam(':image', $this->image);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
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
            $this->name = $row['name'];
            $this->icon = $row['icon'];
            $this->image = $row['image'];
            return true;
        }
        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name,
                      icon = :icon,
                      image = :image
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        $this->image = htmlspecialchars(strip_tags($this->image));

        // Bind values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':icon', $this->icon);
        $stmt->bindParam(':image', $this->image);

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
}
?>