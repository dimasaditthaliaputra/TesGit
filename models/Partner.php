<?php
/**
 * FILE: models/Partner.php
 * FUNCTION: Model to manage partner data
 */

class Partner {
    private $conn;
    private $table = 'partner';

    public $id;
    public $partner_name;
    public $partner_logo;
    public $url;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (partner_name, partner_logo, url) 
                  VALUES (:partner_name, :partner_logo, :url) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->partner_name = htmlspecialchars(strip_tags($this->partner_name));
        $this->partner_logo = htmlspecialchars(strip_tags($this->partner_logo));
        $this->url = htmlspecialchars(strip_tags($this->url));

        // Bind values
        $stmt->bindParam(':partner_name', $this->partner_name);
        $stmt->bindParam(':partner_logo', $this->partner_logo);
        $stmt->bindParam(':url', $this->url);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    // Read all (Used by getAll.php for DataTables population)
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY partner_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    // Read one (Used by Edit/Update and Delete logic)
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->partner_name = $row['partner_name'];
            $this->partner_logo = $row['partner_logo'];
            $this->url = $row['url'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET partner_name = :partner_name,
                      partner_logo = :partner_logo,
                      url = :url
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->partner_name = htmlspecialchars(strip_tags($this->partner_name));
        $this->partner_logo = htmlspecialchars(strip_tags($this->partner_logo));
        $this->url = htmlspecialchars(strip_tags($this->url));

        // Bind values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':partner_name', $this->partner_name);
        $stmt->bindParam(':partner_logo', $this->partner_logo);
        $stmt->bindParam(':url', $this->url);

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
}