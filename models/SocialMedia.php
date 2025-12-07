<?php
/**
 * FILE: models/SocialMedia.php
 * PURPOSE: Model for managing social media platform data
 */

class SocialMedia {
    private $conn;
    private $table = 'social_media_platform';

    public $id;
    public $name;
    public $icon;
    public $image;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Retrieves all social media entries.
     * @return PDOStatement Returns a PDOStatement object containing the results.
     */
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    /**
     * Reads a single social media entry by ID.
     * @return bool True if record is found, false otherwise.
     */
    public function readOne() {
        $query = "SELECT id, name, icon, image FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->name = $row['name'];
            $this->icon = $row['icon'];
            $this->image = $row['image'];
            return true;
        }
        return false;
    }

    /**
     * Creates a new social media entry.
     * @return bool True on success, false on failure.
     */
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (name, icon, image) 
                  VALUES (:name, :icon, :image) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize and bind
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        $this->image = htmlspecialchars(strip_tags($this->image));
        
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':icon', $this->icon);
        $stmt->bindParam(':image', $this->image);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        return false;
    }

    /**
     * Updates an existing social media entry.
     * @return bool True on success, false on failure.
     */
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name,
                      icon = :icon,
                      image = :image
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize and bind
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->icon = htmlspecialchars(strip_tags($this->icon));
        $this->image = htmlspecialchars(strip_tags($this->image));

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':icon', $this->icon);
        $stmt->bindParam(':image', $this->image);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    /**
     * Deletes a social media entry by ID.
     * @return bool True on success, false on failure.
     */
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
?>