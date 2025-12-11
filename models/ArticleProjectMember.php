<?php
/**
 * FILE: models/ArticleProjectMember.php
 * PURPOSE: Model for managing Article Project Member data.
 */

class ArticleProjectMember {
    private $conn;
    private $table = 'article_project_member';
    private $project_table = 'projects';
    private $member_table = 'lab_member';

    public $id;
    public $project_id;
    public $lab_member_id;
    public $title;
    public $year;

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (project_id, lab_member_id, title, year) 
                  VALUES (:project_id, :lab_member_id, :title, :year) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Sanitize and Bind
        $this->title = htmlspecialchars(strip_tags($this->title));
        
        $stmt->bindParam(':project_id', $this->project_id, PDO::PARAM_INT);
        $stmt->bindParam(':lab_member_id', $this->lab_member_id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':year', $this->year);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }

        // Error logging (Uncomment for debugging)
        // error_log("ArticleProjectMember CREATE failed: " . json_encode($stmt->errorInfo()));
        return false;
    }

    // READ ALL (Untuk DataTables)
    public function readAll() {
        // Query untuk join agar mendapatkan nama Project dan Member
        $query = "SELECT 
                    a.id, 
                    a.title, 
                    a.year, 
                    p.project_title as project_name,
                    m.name as member_name
                  FROM " . $this->table . " a
                  JOIN " . $this->project_table . " p ON a.project_id = p.id
                  JOIN " . $this->member_table . " m ON a.lab_member_id = m.id
                  ORDER BY a.year DESC, p.project_title ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // READ ONE
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->project_id = $row['project_id'];
            $this->lab_member_id = $row['lab_member_id'];
            $this->title = $row['title'];
            $this->year = $row['year'];
            return true;
        }
        return false;
    }

    // UPDATE
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET project_id = :project_id,
                      lab_member_id = :lab_member_id,
                      title = :title,
                      year = :year
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Sanitize and Bind
        $this->title = htmlspecialchars(strip_tags($this->title));
        
        $stmt->bindParam(':project_id', $this->project_id, PDO::PARAM_INT);
        $stmt->bindParam(':lab_member_id', $this->lab_member_id, PDO::PARAM_INT);
        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':year', $this->year);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // DELETE
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Helper: Get all Projects (for dropdown)
    public function getAllProjects() {
        $query = "SELECT id, project_title FROM " . $this->project_table . " ORDER BY project_title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Helper: Get all Members (for dropdown)
    public function getAllMembers() {
        $query = "SELECT id, name FROM " . $this->member_table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>