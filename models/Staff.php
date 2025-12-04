<?php

class Staff {
    private $conn;
    private $table = 'staff';

    public $id;
    public $name;
    public $position;
    public $email;
    public $profile_image;
    public $bio;
    public $nip;
    public $nidn;
    

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create() {
        $query = "INSERT INTO {$this->table}
                  (name, position, email, profile_image, bio, nip, nidn)
                  VALUES (:name, :position, :email, :profile_image, :bio, :nip, :nidn)
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->position = htmlspecialchars(strip_tags($this->position));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->profile_image = htmlspecialchars(strip_tags($this->profile_image));
        $this->bio = htmlspecialchars(strip_tags($this->bio));
        $this->nip = htmlspecialchars(strip_tags($this->nip));
        $this->nidn = htmlspecialchars(strip_tags($this->nidn));

        // bind
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':position', $this->position);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':bio', $this->bio);
        $stmt->bindParam(':nip', $this->nip);
        $stmt->bindParam(':nidn', $this->nidn);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // READ ALL
    public function readAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY position ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // PAGINATED
    public function readPaginated($limit, $offset) {
        $query = "SELECT * FROM {$this->table}
                  ORDER BY id DESC
                  LIMIT :limit OFFSET :offset";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    public function countAll() {
        $query = "SELECT COUNT(*) AS total FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // READ ONE
    public function readOne() {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->name = $row['name'];
            $this->position = $row['position'];
            $this->email = $row['email'];
            $this->profile_image = $row['profile_image'];
            $this->bio = $row['bio'];
            $this->nip = $row['nip'];
            $this->nidn = $row['nidn'];
            return true;
        }

        return false;
    }

    // UPDATE
    public function update() {
        $query = "UPDATE {$this->table} SET
                  name = :name,
                  position = :position,
                  email = :email,
                  profile_image = :profile_image,
                  bio = :bio,
                  nip = :nip,
                  nidn = :nidn
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // sanitize & bind
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':name', htmlspecialchars(strip_tags($this->name)));
        $stmt->bindParam(':position', htmlspecialchars(strip_tags($this->position)));
        $stmt->bindParam(':email', htmlspecialchars(strip_tags($this->email)));
        $stmt->bindParam(':profile_image', htmlspecialchars(strip_tags($this->profile_image)));
        $stmt->bindParam(':bio', htmlspecialchars(strip_tags($this->bio)));
        $stmt->bindParam(':nip', htmlspecialchars(strip_tags($this->nip)));
        $stmt->bindParam(':nidn', htmlspecialchars(strip_tags($this->nidn)));

        return $stmt->execute();
    }

    // DELETE
    public function delete() {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
    }

    // SEARCH
    public function search($keyword) {
        $query = "SELECT * FROM {$this->table}
                  WHERE name ILIKE :keyword
                  OR position ILIKE :keyword
                  OR email ILIKE :keyword
                  OR nip ILIKE :keyword
                  ORDER BY id DESC";

        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(":keyword", $keyword);
        $stmt->execute();
        return $stmt;
    }
}

?>
