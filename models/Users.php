<?php
class Users
{
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $password;
    public $email;
    public $id_roles;
    public $role_name;
    public $id_member;
    public $remember_token;
    public $remember_token_expires_at;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create()
    {
        $query = "INSERT INTO " . $this->table_name . " (username, password, email, id_roles, id_member) VALUES (:username, :password, :email, :id_roles, :id_member)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id_roles', $this->id_roles);
        $stmt->bindParam(':id_member', $this->id_member);
        return $stmt->execute();
    }

    public function readAll()
    {
        $query = "SELECT * FROM get_users_details()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function update()
    {
        $query = "UPDATE " . $this->table_name . " SET username = :username, password = :password, email = :email, id_roles = :id_roles, id_member = :id_member WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $this->username);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':id_roles', $this->id_roles);
        $stmt->bindParam(':id_member', $this->id_member);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function delete()
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        return $stmt->execute();
    }

    public function readOne()
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();
        return $stmt;
    }

    public function countAll()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    public function getByUsername($username)
    {
        // Query dengan JOIN untuk mengambil nama role sekalian
        $query = "SELECT u.*, r.role_name
                  FROM " . $this->table_name . " u
                  LEFT JOIN roles r ON u.id_roles = r.id
                  WHERE u.username = :username 
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $username = htmlspecialchars(strip_tags($username));

        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id = $row['id'];
            $this->username = $row['username'];
            $this->password = $row['password'];
            $this->id_roles  = $row['id_roles'];
            $this->id_member = $row['id_member'];
            $this->role_name = $row['role_name'];
            return true;
        }

        return false;
    }

    // app/models/User.php
    public function getById($id)
    {
        // Query untuk mendapatkan data pengguna dan nama role berdasarkan id_users
        $query = "SELECT u.*, r.role_name 
              FROM " . $this->table_name . " u
              LEFT JOIN roles r ON u.id_roles = r.id
              WHERE u.id = :id
              LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Isi properti objek User dengan data yang ditemukan
            $this->id           = $row['id'];
            $this->username     = $row['username'];
            $this->password     = $row['password'];
            $this->email        = $row['email'];
            $this->id_roles     = $row['id_roles'];
            $this->id_member    = $row['id_member'];
            $this->role_name    = $row['role_name']; // Pastikan ini tersedia

            return true;
        }

        return false;
    }
}
