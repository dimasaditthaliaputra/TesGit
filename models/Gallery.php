<?php
/**
 * FILE: models/Gallery.php
 * FUNGSI: Model untuk mengelola data galery
 */

class Gallery {
    private $conn;
    private $table = 'gallery';

    public $id;
    public $title;
    public $description;
    public $media_type;
    public $image_name;
    public $video_url;
    public $upload_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    private function cleanInput($data) {
        if (is_null($data)) {
            return '';
        }
        return htmlspecialchars(strip_tags($data));
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (title, description, media_type, image_name, video_url, upload_date) 
                  VALUES (:title, :description, :media_type, :image_name, :video_url, :upload_date) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        $this->title       = $this->cleanInput($this->title);
        $this->description = $this->cleanInput($this->description);
        $this->media_type  = $this->cleanInput($this->media_type);
        $this->video_url   = $this->cleanInput($this->video_url);
        $this->upload_date = $this->cleanInput($this->upload_date);
        
        $clean_image = $this->cleanInput($this->image_name);
        if (empty($clean_image)) $clean_image = null;
        if (empty($this->video_url)) $this->video_url = null;

        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':media_type', $this->media_type);
        $stmt->bindParam(':image_name', $clean_image);
        $stmt->bindParam(':video_url', $this->video_url);
        $stmt->bindParam(':upload_date', $this->upload_date);

        try {
            if ($stmt->execute()) {
                $row = $stmt->fetch();
                $this->id = $row['id'];
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database Error: " . $e->getMessage());
            return false;
        }
        return false;
    }

    public function createPhoto() {
        $this->media_type = 'photo';
        $this->video_url = null; 
        
        return $this->create();
    }

    public function createVideo() {
        $this->media_type = 'video';
        if (!isset($this->image_name)) {
            $this->image_name = null;
        }
        return $this->create();
    }

    public function readAllVideo() {
        $query = "SELECT id, title, description, media_type, video_url, upload_date FROM " . $this->table . " WHERE media_type = 'video' ORDER BY upload_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readAllPhoto() {
        $query = "SELECT id, title, description, media_type, image_name, upload_date FROM " . $this->table . " WHERE media_type = 'photo' ORDER BY upload_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->title = $row['title'];
            $this->description = $row['description'];
            $this->media_type = $row['media_type'];
            $this->image_name = $row['image_name'];
            $this->video_url = $row['video_url'];
            $this->upload_date = $row['upload_date'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title,
                      description = :description,
                      media_type = :media_type,
                      image_name = :image_name,
                      video_url = :video_url,
                      upload_date = :upload_date
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        
        $this->id          = $this->cleanInput($this->id);
        $this->title       = $this->cleanInput($this->title);
        $this->description = $this->cleanInput($this->description);
        $this->media_type  = $this->cleanInput($this->media_type);
        $this->video_url   = $this->cleanInput($this->video_url);
        $this->upload_date = $this->cleanInput($this->upload_date);
        
        $clean_image = $this->cleanInput($this->image_name);
        if (empty($clean_image)) $clean_image = null;
        if (empty($this->video_url)) $this->video_url = null;

        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':media_type', $this->media_type);
        $stmt->bindParam(':image_name', $clean_image);
        $stmt->bindParam(':video_url', $this->video_url);
        $stmt->bindParam(':upload_date', $this->upload_date);

        try {
            if ($stmt->execute()) {
                return true;
            }
        } catch (PDOException $e) {
            error_log("Database Error Update: " . $e->getMessage());
            return false;
        }
        return false;
    }

    public function updatePhoto() {
        $this->media_type = 'photo';
        $this->video_url = null;
        return $this->update();
    }

    public function updateVideo() {
        $this->media_type = 'video';
        if (!isset($this->image_name)) {
            $this->image_name = null;
        }
        return $this->update();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = $this->cleanInput($this->id);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}