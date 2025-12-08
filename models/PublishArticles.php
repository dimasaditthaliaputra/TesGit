<?php
/**
 * FILE: models/PublishArticles.php
 * FUNCTION: Model untuk mengelola data publish_articles menggunakan Stored Procedures/Functions
 */

class PublishArticles {
    private $conn;
    private $table = 'publish_articles';

    public $id;
    public $project_id;
    public $title;
    public $year;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. READ ALL
    public function getAll() {
        $query = "SELECT * FROM fn_get_all_publish_articles()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt;
    }

    // 2. CREATE
    public function create() {
        $query = "CALL sp_insert_publish_article(:project_id, :title, :year, NULL)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->project_id = htmlspecialchars(strip_tags($this->project_id));
        $this->year = htmlspecialchars(strip_tags($this->year));

        // Bind Values
        $stmt->bindParam(':project_id', $this->project_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':year', $this->year);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // 3. READ ONE
    public function readOne() {
        $query = "SELECT * FROM fn_get_publish_article_by_id(:id) LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->id = $row['id'];
            $this->project_id = $row['project_id'];
            $this->title = $row['title'];
            $this->year = $row['year'];
            return true;
        }

        return false;
    }

    // 4. UPDATE
    public function update() {
        $query = "CALL sp_update_publish_article(:id, :project_id, :title, :year)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->id = htmlspecialchars(strip_tags($this->id));
        $this->project_id = htmlspecialchars(strip_tags($this->project_id));
        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->year = htmlspecialchars(strip_tags($this->year));

        // Bind Values
        $stmt->bindParam(':id', $this->id);
        $stmt->bindParam(':project_id', $this->project_id);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':year', $this->year);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // 5. DELETE
    public function delete() {
        $query = "CALL sp_delete_publish_article(:id)";
        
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