<?php

class Contact {
    private $conn;
    private $table = 'contact_us'; // Change this to your table name for contact messages

    public $id;
    public $name;
    public $institution;
    public $email;
    public $phone_number;
    public $message;
    public $submit_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (name, institution, email, phone_number, message) 
                  VALUES (:name, :institution, :email, :phone_number, :message) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize inputs
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->institution = htmlspecialchars(strip_tags($this->institution));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone_number = htmlspecialchars(strip_tags($this->phone_number));
        $this->message = htmlspecialchars(strip_tags($this->message));

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':institution', $this->institution);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone_number', $this->phone_number);
        $stmt->bindParam(':message', $this->message);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all contact messages
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY date_submitted DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read paginated messages
    public function readPaginated($limit, $offset) {
        $query = "SELECT * FROM " . $this->table . "
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // Count all messages
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Read one message
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->name = $row['name'];
            $this->institution = $row['institution'];
            $this->email = $row['email'];
            $this->phone_number = $row['phone_number'];
            $this->message = $row['message'];
            $this->submit_date = $row['submit_date'];
            return true;
        }

        return false;
    }

    // Delete message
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

    // Search messages
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE name ILIKE :keyword 
                     OR institution ILIKE :keyword 
                     OR email ILIKE :keyword 
                     OR phone_number ILIKE :keyword 
                     OR message ILIKE :keyword
                  ORDER BY submit_date DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>
