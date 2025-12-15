<?php
/**
 * FILE: models/Staff.php
 * FUNGSI: Model untuk mengelola data staff
 */

class Products {
    private $conn;
    private $table = 'products';

    public $id;
    public $product_name;
    public $description;
    public $image_name;
    public $release_date;
    public $product_link;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (product_name, description, image_name, release_date, product_link) 
                  VALUES (:product_name, :description, :image_name, :release_date, :product_link) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->product_name = htmlspecialchars(strip_tags($this->product_name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->image_name = htmlspecialchars(strip_tags($this->image_name));
        $this->release_date = htmlspecialchars(strip_tags($this->release_date));
        $this->product_link = htmlspecialchars(strip_tags($this->product_link));

        // Bind values
        $stmt->bindParam(':product_name', $this->product_name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':image_name', $this->image_name);
        $stmt->bindParam(':release_date', $this->release_date);
        $stmt->bindParam(':product_link', $this->product_link);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY product_name ASC";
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
            $this->product_name = $row['product_name'];
            $this->description = $row['description'];
            $this->image_name = $row['image_name'];
            $this->release_date = $row['release_date'];
            $this->product_link = $row['product_link'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET product_name = :product_name,
                      description = :description,
                      image_name = :image_name,
                      release_date = :release_date,
                      product_link = :product_link
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->product_name = htmlspecialchars(strip_tags($this->product_name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->image_name = htmlspecialchars(strip_tags($this->image_name));
        $this->release_date = htmlspecialchars(strip_tags($this->release_date));
        $this->product_link = htmlspecialchars(strip_tags($this->product_link));

        // Bind values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':product_name', $this->product_name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':image_name', $this->image_name);
        $stmt->bindParam(':release_date', $this->release_date);
        $stmt->bindParam(':product_link', $this->product_link);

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
                  WHERE product_name ILIKE :keyword 
                     OR description ILIKE :keyword 
                     OR product_link ILIKE :keyword
                  ORDER BY id DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>