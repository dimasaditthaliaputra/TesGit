<?php
/**
 * FILE: models/News.php
 */

class News {
    private $conn;
    private $table = 'news';

    public $id;
    public $title;
    public $content;
    public $image_name;
    public $publish_date;
    public $is_publish;
    public $created_by;
    public $created_by_name; // Tambahan untuk JOIN

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        // Query Standard
        $query = "INSERT INTO " . $this->table . " 
                  (title, content, image_name, publish_date, is_publish, created_by) 
                  VALUES (:title, :content, :image_name, :publish_date, :is_publish, :created_by)";

        $stmt = $this->conn->prepare($query);

        // Sanitize field lain TAPI JANGAN CONTENT
        $this->title = htmlspecialchars(strip_tags($this->title));
        
        // PENTING: Biarkan content apa adanya (HTML)
        // $this->content = htmlspecialchars(strip_tags($this->content)); << INI DIHAPUS
        
        $this->image_name = htmlspecialchars(strip_tags($this->image_name));
        $this->publish_date = htmlspecialchars(strip_tags($this->publish_date));
        $this->is_publish = htmlspecialchars(strip_tags($this->is_publish));
        $this->created_by = htmlspecialchars(strip_tags($this->created_by));

        // Bind values
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':content', $this->content); // Raw HTML masuk sini
        $stmt->bindParam(':image_name', $this->image_name);
        $stmt->bindParam(':publish_date', $this->publish_date);
        $stmt->bindParam(':is_publish', $this->is_publish);
        $stmt->bindParam(':created_by', $this->created_by);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title,
                      content = :content,
                      image_name = :image_name,
                      publish_date = :publish_date,
                      is_publish = :is_publish
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        // JANGAN SANITIZE CONTENT
        $this->image_name = htmlspecialchars(strip_tags($this->image_name));
        $this->publish_date = htmlspecialchars(strip_tags($this->publish_date));
        $this->is_publish = htmlspecialchars(strip_tags($this->is_publish));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':content', $this->content);
        $stmt->bindParam(':image_name', $this->image_name);
        $stmt->bindParam(':publish_date', $this->publish_date);
        $stmt->bindParam(':is_publish', $this->is_publish);
        $stmt->bindParam(':id', $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read paginated (Perbaikan JOIN)
    public function readPaginated($limit, $offset) {
        $query = "SELECT n.*, u.username as created_by_name 
                  FROM " . $this->table . " n
                  LEFT JOIN users u ON n.created_by = u.id
                  ORDER BY n.publish_date DESC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt;
    }

    // Read One (Perbaikan JOIN dan mapping)
    public function readOne() {
        $query = "SELECT n.*, u.username as created_by_name 
                  FROM " . $this->table . " n
                  LEFT JOIN users u ON n.created_by = u.id
                  WHERE n.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->title = $row['title'];
            $this->content = $row['content'];
            $this->image_name = $row['image_name'];
            $this->publish_date = $row['publish_date'];
            $this->is_publish = $row['is_publish'];
            $this->created_by = $row['created_by'];
            $this->created_by_name = $row['created_by_name'];
            return true;
        }
        return false;
    }

    // Count all (Sama seperti lama)
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }
    
    // Delete (Sama seperti lama)
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);
        if ($stmt->execute()) return true;
        return false;
    }

    // Read All
    public function readAll() {
        // 1. Define the Users table name. Assuming it's 'users'.
        $user_table = "users";

        // 2. Correct the query to include a JOIN and alias the columns correctly.
        $query = "SELECT n.*, u.username as created_by_name 
                  FROM " . $this->table . " n
                  LEFT JOIN " . $user_table . " u ON n.created_by = u.id";

        // 3. Prepare and Execute the statement
        $stmt = $this->conn->prepare($query);
        
        // In a real system, you would check if execution succeeded:
        if ($stmt->execute()) {
            // 4. Fetch all results
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        }
        
        // Handle error if execute fails
        return []; 
    }
}
?>