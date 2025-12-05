<?php
/**
 * FILE: models/Member.php
 * FUNGSI: Model untuk mengelola data member (DIREVISI TOTAL)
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
    public $user_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (name, email, phone, profile_image, join_date, status, user_id) 
                  VALUES (:name, :email, :phone, :profile_image, :join_date, :status, :user_id) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Konversi string kosong ke NULL untuk kolom integer (user_id)
        $user_id_value = empty($this->user_id) ? null : $this->user_id;

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':join_date', $this->join_date);
        $stmt->bindParam(':status', $this->status);
        
        // Binding user_id dengan nilai yang sudah dikonversi ke NULL, wajib PARAM_INT
        $stmt->bindParam(':user_id', $user_id_value, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all (TIDAK ADA PERUBAHAN)
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read all with pagination (TIDAK ADA PERUBAHAN)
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

    // Count all (TIDAK ADA PERUBAHAN)
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // Read one (TIDAK ADA PERUBAHAN)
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
            $this->user_id = $row['user_id'];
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
                      status = :status,
                      user_id = :user_id
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Konversi string kosong ke NULL untuk kolom integer (user_id)
        $user_id_value = empty($this->user_id) ? null : $this->user_id;
        
        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':join_date', $this->join_date);
        $stmt->bindParam(':status', $this->status);

        // Binding ID sebagai INT
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        // Binding user_id dengan nilai yang sudah dikonversi ke NULL, wajib PARAM_INT
        $stmt->bindParam(':user_id', $user_id_value, PDO::PARAM_INT); 

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        // Note: Sanitasi data TIDAK DILAKUKAN DI SINI, karena ID sudah disanitasi oleh Controller
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT); // Tambahkan PARAM_INT

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Search (TIDAK ADA PERUBAHAN)
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE name ILIKE :keyword 
                       OR email ILIKE :keyword 
                       OR join_date ILIKE :keyword
                  ORDER BY id DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>