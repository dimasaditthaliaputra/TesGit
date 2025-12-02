<?php
/**
 * FILE: models/Staff.php
 * FUNGSI: Model untuk mengelola data staff
 */

class Ruangan {
    private $conn;
    private $table = 'lab_rooms';

    public $id_room;
    public $room_name;
    public $location;
    public $capacity;
    public $image_room;
    public $is_accessible;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (room_name, location, capacity, image_room, is_accessible) 
                  VALUES (:room_name, :location, :capacity, :image_room, :is_accessible) 
                  RETURNING id_room";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->room_name = htmlspecialchars(strip_tags($this->room_name));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->image_room = htmlspecialchars(strip_tags($this->image_room));
        $this->is_accessible = htmlspecialchars(strip_tags($this->is_accessible));

        // Bind values
        $stmt->bindParam(':room_name', $this->room_name);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':capacity', $this->capacity);
        $stmt->bindParam(':image_room', $this->image_room);
        $stmt->bindParam(':is_accessible', $this->is_accessible);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id_room = $row['id_room'];
            return true;
        }

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY id_room DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read all with pagination
    public function readPaginated($limit, $offset) {
        $query = "SELECT * FROM " . $this->table . " 
                  ORDER BY id_room DESC 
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
        $query = "SELECT * FROM " . $this->table . " WHERE id_room = :id_room LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_room', $this->id_room);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->room_name = $row['room_name'];
            $this->location = $row['location'];
            $this->capacity = $row['capacity'];
            $this->image_room = $row['image_room'];
            $this->is_accessible = $row['is_accessible'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET room_name = :room_name,
                      location = :location,
                      capacity = :capacity,
                      image_room = :image_room,
                      is_accessible = :is_accessible
                  WHERE id_room = :id_room";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id_room = htmlspecialchars(strip_tags($this->id_room));
        $this->room_name = htmlspecialchars(strip_tags($this->room_name));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->image_room = htmlspecialchars(strip_tags($this->image_room));
        $this->is_accessible = htmlspecialchars(strip_tags($this->is_accessible));

        // Bind values
        $stmt->bindParam(':id_room', $this->id_room);
        $stmt->bindParam(':room_name', $this->room_name);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':capacity', $this->capacity);
        $stmt->bindParam(':image_room', $this->image_room);
        $stmt->bindParam(':is_accessible', $this->is_accessible);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id_room = :id_room";
        $stmt = $this->conn->prepare($query);

        $this->id_room = htmlspecialchars(strip_tags($this->id_room));
        $stmt->bindParam(':id_room', $this->id_room);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Search
    public function search($keyword) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE room_name ILIKE :keyword 
                     OR location ILIKE :keyword
                     OR capacity::text ILIKE :keyword
                     OR is_accessible ILIKE :keyword
                  ORDER BY id_room DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt;
    }
}
?>