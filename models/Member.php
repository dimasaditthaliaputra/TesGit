<?php
/**
 * FILE: models/Member.php
 * PURPOSE: Model for managing lab member data
 */

class Member {
    private $conn;
    private $table = 'lab_member'; 

    public $id;
    public $name;
    public $email;
    public $phone;
    public $profile_image;
    public $join_date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (name, email, phone, profile_image, join_date, status) 
                  VALUES (:name, :email, :phone, :profile_image, :join_date, :status) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':join_date', $this->join_date);
        $stmt->bindParam(':status', $this->status);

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

    // Read one
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->profile_image = $row['profile_image'];
            $this->join_date = $row['join_date'];
            $this->status = $row['status'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name,
                      email = :email,
                      phone = :phone,
                      profile_image = :profile_image,
                      join_date = :join_date,
                      status = :status
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        
        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':join_date', $this->join_date);
        $stmt->bindParam(':status', $this->status);

        // Binding ID as INT
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT); 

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