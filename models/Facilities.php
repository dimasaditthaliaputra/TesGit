<?php
/**
 * FILE: models/Facilities.php
 * PURPOSE: Model for managing lab facilities data
 */

class Facilities {
    private $conn;
    private $table = 'lab_facilities';

    public $id_facility;
    public $facility_name;
    public $quantity;
    public $image_facility;
    public $description;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (facility_name, quantity, image_facility, description) 
                  VALUES (:facility_name, :quantity, :image_facility, :description) 
                  RETURNING id_facility";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->facility_name = htmlspecialchars(strip_tags($this->facility_name));
        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->image_facility = htmlspecialchars(strip_tags($this->image_facility));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // Bind values
        $stmt->bindParam(':facility_name', $this->facility_name);
        $stmt->bindParam(':quantity', $this->quantity);
        $stmt->bindParam(':image_facility', $this->image_facility);
        $stmt->bindParam(':description', $this->description);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id_facility = $row['id_facility'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY facility_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read one
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id_facility = :id_facility LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_facility', $this->id_facility);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->facility_name = $row['facility_name'];
            $this->quantity = $row['quantity'];
            $this->image_facility = $row['image_facility'];
            $this->description = $row['description'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET facility_name = :facility_name,
                      quantity = :quantity,
                      image_facility = :image_facility,
                      description = :description
                  WHERE id_facility = :id_facility";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id_facility = htmlspecialchars(strip_tags($this->id_facility));
        $this->facility_name = htmlspecialchars(strip_tags($this->facility_name));
        $this->quantity = htmlspecialchars(strip_tags($this->quantity));
        $this->image_facility = htmlspecialchars(strip_tags($this->image_facility));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // Bind values
        $stmt->bindParam(':id_facility', $this->id_facility);
        $stmt->bindParam(':facility_name', $this->facility_name);
        $stmt->bindParam(':quantity', $this->quantity);
        $stmt->bindParam(':image_facility', $this->image_facility);
        $stmt->bindParam(':description', $this->description);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id_facility = :id_facility";
        $stmt = $this->conn->prepare($query);

        $this->id_facility = htmlspecialchars(strip_tags($this->id_facility));
        $stmt->bindParam(':id_facility', $this->id_facility);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>