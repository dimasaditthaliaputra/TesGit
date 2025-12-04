<?php
/**
 * FILE: models/Staff.php
 * FUNGSI: Model untuk mengelola data staff
 */

class Galery {
    private $conn;
    private $table = 'gallery';

    public $id;
    public $title;
    public $description;
    public $media_type;
    public $media_name;
    public $upload_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (title, description, media_type, media_name, upload_date) 
                  VALUES (:title, :description, :media_type, :media_name, :upload_date) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->media_type = htmlspecialchars(strip_tags($this->media_type));
        $this->media_name = htmlspecialchars(strip_tags($this->media_name));
        $this->upload_date = htmlspecialchars(strip_tags($this->upload_date));

        // Bind values
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':media_type', $this->media_type);
        $stmt->bindParam(':media_name', $this->media_name);
        $stmt->bindParam(':upload_date', $this->upload_date);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY upload_date DESC";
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
            $this->description = $row['description'];
            $this->media_type = $row['media_type'];
            $this->media_name = $row['media_name'];
            $this->upload_date = $row['upload_date'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title,
                      description = :description,
                      media_type = :media_type,
                      media_name = :media_name,
                      upload_date = :upload_date
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->media_type = htmlspecialchars(strip_tags($this->media_type));
        $this->media_name = htmlspecialchars(strip_tags($this->media_name));
        $this->upload_date = htmlspecialchars(strip_tags($this->upload_date));

        // Bind values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':media_type', $this->media_type);
        $stmt->bindParam(':media_name', $this->media_name);
        $stmt->bindParam(':upload_date', $this->upload_date);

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
                     OR upload_date ILIKE :keyword
                  ORDER BY id DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>