<?php
/**
 * FILE: app/models/User.php
 * FUNGSI: Model untuk mengelola data user dan login
 */

class User {
    private $conn;
    private $table = 'users';

    // Properties sesuai kolom database
    public $id_users;
    public $username;
    public $password;
    public $id_roles;
    public $role_name; // Property tambahan dari hasil JOIN

    public function __construct($db) {
        $this->conn = $db;
    }

    // Ambil data user berdasarkan username
    public function getByUsername($username) {
        // Query dengan JOIN untuk mengambil nama role sekalian
        $query = "SELECT u.*, r.role_name 
                  FROM " . $this->table . " u
                  LEFT JOIN roles r ON u.id_roles = r.id
                  WHERE u.username = :username 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $username = htmlspecialchars(strip_tags($username));
        
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id_users = $row['id'];
            $this->username = $row['username'];
            $this->password = $row['password'];
            $this->id_roles  = $row['id_roles'];
            $this->role_name = $row['role_name']; // 'admin' atau 'lab_member'
            return true;
        }

        return false;
    }
}
?>