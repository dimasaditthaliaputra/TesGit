<?php
/**
 * FILE: models/Content.php
 * PURPOSE: Model for managing content data from the 'about_content' table
 */

class Content {
    private $conn;
    private $table = 'about_content'; 

    public $id_content;
    public $content_key;
    public $content_title;
    public $content_description;
    public $image_path;
    public $last_updated; // Kept as property for read operations

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        // Removed last_updated from the INSERT statement to rely on database default (NOW())
        $query = "INSERT INTO " . $this->table . " 
                  (content_key, content_title, content_description, image_path) 
                  VALUES (:content_key, :content_title, :content_description, :image_path) 
                  RETURNING id_content";

        $stmt = $this->conn->prepare($query);

        // Sanitize and bind
        $this->content_key = htmlspecialchars(strip_tags($this->content_key));
        $this->content_title = htmlspecialchars(strip_tags($this->content_title));
        $this->content_description = htmlspecialchars(strip_tags($this->content_description));
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));

        $stmt->bindParam(':content_key', $this->content_key);
        $stmt->bindParam(':content_title', $this->content_title);
        $stmt->bindParam(':content_description', $this->content_description);
        $stmt->bindParam(':image_path', $this->image_path);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id_content = $row['id_content'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY content_title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read one
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id_content = :id_content LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_content', $this->id_content);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->content_key = $row['content_key'];
            $this->content_title = $row['content_title'];
            $this->content_description = $row['content_description'];
            $this->image_path = $row['image_path'];
            $this->last_updated = $row['last_updated'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        // Removed last_updated from the UPDATE statement to rely on database NOW() or trigger/timestamp mechanism
        $query = "UPDATE " . $this->table . " 
                  SET content_key = :content_key,
                      content_title = :content_title,
                      content_description = :content_description,
                      image_path = :image_path,
                      last_updated = NOW()
                  WHERE id_content = :id_content";

        $stmt = $this->conn->prepare($query);

        // Sanitize and bind
        $this->id_content = htmlspecialchars(strip_tags($this->id_content));
        $this->content_key = htmlspecialchars(strip_tags($this->content_key));
        $this->content_title = htmlspecialchars(strip_tags($this->content_title));
        $this->content_description = htmlspecialchars(strip_tags($this->content_description));
        $this->image_path = htmlspecialchars(strip_tags($this->image_path));

        $stmt->bindParam(':id_content', $this->id_content);
        $stmt->bindParam(':content_key', $this->content_key);
        $stmt->bindParam(':content_title', $this->content_title);
        $stmt->bindParam(':content_description', $this->content_description);
        $stmt->bindParam(':image_path', $this->image_path);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id_content = :id_content";
        $stmt = $this->conn->prepare($query);

        $this->id_content = htmlspecialchars(strip_tags($this->id_content));
        $stmt->bindParam(':id_content', $this->id_content);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
    
    // Count all
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }
}
?>