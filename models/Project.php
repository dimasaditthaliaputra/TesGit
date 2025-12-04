<?php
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
    public $gambar_project;

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. CREATE (Tambah Data)
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET project_title=:title, category=:cat, start_date=:start, 
                      end_date=:end, is_present=:present, short_description=:desc, 
                      gambar_project=:img";

        $stmt = $this->conn->prepare($query);

        // Binding data dengan pembersihan (Sanitasi input harusnya dilakukan di Controller, namun ini adalah lapisan pengamanan Model)
        $stmt->bindParam(":title", $this->project_title);
        $stmt->bindParam(":cat", $this->category);
        $stmt->bindParam(":start", $this->start_date);
        $stmt->bindParam(":end", $this->end_date);
        $stmt->bindParam(":present", $this->is_present, PDO::PARAM_INT);
        $stmt->bindParam(":desc", $this->short_description);
        $stmt->bindParam(":img", $this->gambar_project);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 2. READ ONE (Ambil 1 Data berdasarkan ID) - Menggunakan LIMIT 1 untuk kompatibilitas SQL
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1"; 
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        // Error handling yang lebih baik
        if (!$stmt->execute()) {
             error_log("Database Error in readOne: " . json_encode($stmt->errorInfo()));
             return false;
        }

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $this->project_title = $row['project_title'];
            $this->category = $row['category'];
            $this->start_date = $row['start_date'];
            $this->end_date = $row['end_date'];
            $this->is_present = $row['is_present'];
            $this->short_description = $row['short_description'];
            $this->gambar_project = isset($row['gambar_project']) ? $row['gambar_project'] : '';
            return true;
        }
        return false;
    }

    // 3. UPDATE (Edit Data)
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET project_title=:title, category=:cat, start_date=:start,
                      end_date=:end, is_present=:present, short_description=:desc,
                      gambar_project=:img
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);
        
        // Binding data
        $stmt->bindParam(":title", $this->project_title);
        $stmt->bindParam(":cat", $this->category);
        $stmt->bindParam(":start", $this->start_date);
        $stmt->bindParam(":end", $this->end_date);
        $stmt->bindParam(":present", $this->is_present, PDO::PARAM_INT);
        $stmt->bindParam(":desc", $this->short_description);
        $stmt->bindParam(":img", $this->gambar_project);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 4. DELETE (Hapus Data)
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 5. READ ALL (Untuk DataTables)
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY project_title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt; 
    }
}
?>