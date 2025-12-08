<?php
/**
 * FILE: models/Pilar.php
 * FUNCTION: Model to manage pilar data
 */

class Pilar {
    private $conn;
    private $table = 'pilar'; // Assuming the table name is 'pilar'

    public $id;
    public $title;
    public $icon_image;
    public $description;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (title, icon_image, description) 
                  VALUES (:title, :icon_image, :description) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->icon_image = htmlspecialchars(strip_tags($this->icon_image));
        $this->description = htmlspecialchars(strip_tags($this->description));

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

    // Read all (Used by getAll.php for DataTables population)
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        // Returning PDOStatement to allow fetching later, or fetch all here:
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }

    // Read one (Used by Edit/Update and Delete logic)
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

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
}