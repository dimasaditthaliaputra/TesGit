<?php
/**
 * FILE: models/Staff.php
 * FUNGSI: Model untuk mengelola data staff
 */

class Content {
    private $conn;
    private $table = 'about_content';

    public $id_content;
    public $content_key;
    public $content_title;
    public $content_description;
    public $last_updated;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (content_key, conten_title, conten_description, last_updated) 
                  VALUES (:content_key, :conten_title, :conten_description, :last_updated) 
                  RETURNING id_content";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->content_key = htmlspecialchars(strip_tags($this->content_key));
        $this->content_title = htmlspecialchars(strip_tags($this->content_title));
        $this->content_description = htmlspecialchars(strip_tags($this->content_description));
        $this->last_updated = htmlspecialchars(strip_tags($this->last_updated));

        // Bind values
        $stmt->bindParam(':content_key', $this->content_key);
        $stmt->bindParam(':content_title', $this->content_title);
        $stmt->bindParam(':content_description', $this->content_description);
        $stmt->bindParam(':last_updated', $this->last_updated);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id_content = $row['id_content'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY last_updated DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read all with pagination
    public function readPaginated($limit, $offset) {
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY id_content DESC 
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
        $query = "SELECT * FROM " . $this->table . " WHERE id_content = :id_content LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_content', $this->id_content);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->content_key = $row['content_key'];
            $this->content_title = $row['content_title'];
            $this->content_description = $row['content_description'];
            $this->last_updated = $row['last_updated'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET content_key = :content_key,
                      content_title = :content_title,
                      content_description = :content_description,
                      last_updated = :last_updated,
                      product_link = :product_link
                  WHERE id_content = :id_content";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id_content = htmlspecialchars(strip_tags($this->id_content));
        $this->content_key = htmlspecialchars(strip_tags($this->content_key));
        $this->content_title = htmlspecialchars(strip_tags($this->content_title));
        $this->content_description = htmlspecialchars(strip_tags($this->content_description));
        $this->last_updated = htmlspecialchars(strip_tags($this->last_updated));

        // Bind values
        $stmt->bindParam(':id_content', $this->id_content);
        $stmt->bindParam(':content_key', $this->content_key);
        $stmt->bindParam(':content_title', $this->content_title);
        $stmt->bindParam(':content_description', $this->content_description);
        $stmt->bindParam(':last_updated', $this->last_updated);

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

    // Search
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE content_key ILIKE :keyword 
                     OR content_title ILIKE :keyword
                  ORDER BY id_content DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>