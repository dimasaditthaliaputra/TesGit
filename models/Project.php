<?php
/**
 * FILE: models/Project.php
 * FUNCTION: Model Project (Fixed for PostgreSQL & No Image)
 */

class Project {
    private $conn;
    private $table_name = "projects"; 

    // Properti Object
    public $id;
    public $project_title;
    public $category;
    public $start_date;
    public $end_date;
    public $is_present;
    public $short_description;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. CREATE (Tambah Data)
    public function create() {
        // Menggunakan Stored Procedure: sp_insert_project
        // Urutan parameter: title, category, start, end, present, desc, id (inout)
        $query = "CALL sp_insert_project(:title, :cat, :start, :end, :present, :desc, NULL)";

        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->project_title = htmlspecialchars(strip_tags($this->project_title));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->short_description = htmlspecialchars(strip_tags($this->short_description));

        // Bind Parameters
        $stmt->bindParam(":title", $this->project_title);
        $stmt->bindParam(":cat", $this->category);
        $stmt->bindParam(":start", $this->start_date);

        // Handle NULL date (Penting untuk PostgreSQL)
        if (empty($this->end_date)) {
            $this->end_date = null;
        }
        $stmt->bindParam(":end", $this->end_date);

        // Handle Boolean (PostgreSQL via PDO lebih aman pakai string 'true'/'false' untuk procedure)
        $present_val = $this->is_present ? 'true' : 'false';
        $stmt->bindParam(":present", $present_val);

        $stmt->bindParam(":desc", $this->short_description);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 2. READ ONE (Ambil 1 Data berdasarkan ID)
    public function readOne() {
        // Menggunakan Function: fn_get_project_by_id
        $query = "SELECT * FROM fn_get_project_by_id(:id) LIMIT 1"; 
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        
        if ($stmt->execute()) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $this->project_title = $row['project_title'];
                $this->category = $row['category'];
                $this->start_date = $row['start_date'];
                $this->end_date = $row['end_date'];
                $this->is_present = $row['is_present']; // Akan return true/false atau 1/0
                $this->short_description = $row['short_description'];
                return true;
            }
        }
        return false;
    }

    // 3. UPDATE (Edit Data)
    public function update() {
        // Menggunakan Stored Procedure: sp_update_project
        $query = "CALL sp_update_project(:id, :title, :cat, :start, :end, :present, :desc)";

        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->project_title = htmlspecialchars(strip_tags($this->project_title));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->short_description = htmlspecialchars(strip_tags($this->short_description));
        $this->id = htmlspecialchars(strip_tags($this->id));

        // Bind Parameters
        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":title", $this->project_title);
        $stmt->bindParam(":cat", $this->category);
        $stmt->bindParam(":start", $this->start_date);
        
        if (empty($this->end_date)) {
            $this->end_date = null;
        }
        $stmt->bindParam(":end", $this->end_date);
        
        $present_val = $this->is_present ? 'true' : 'false';
        $stmt->bindParam(":present", $present_val);
        
        $stmt->bindParam(":desc", $this->short_description);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 4. DELETE (Hapus Data)
    public function delete() {
        // Menggunakan Stored Procedure: sp_delete_project
        $query = "CALL sp_delete_project(:id)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 5. READ ALL (Untuk DataTables)
    public function readAll() {
        // Menggunakan Function: fn_get_all_projects
        $query = "SELECT * FROM fn_get_all_projects()";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt; 
    }
}
?>