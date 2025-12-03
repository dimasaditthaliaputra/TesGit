<?php
class Project {
    private $conn;
    private $table_name = "projects"; // Sesuaikan dengan nama tabel di database Anda

    // Properti Object (Sesuai kolom tabel database)
    public $id;
    public $project_title;
    public $category;
    public $start_date;
    public $end_date;
    public $is_present;
    public $short_description;
    public $gambar_project; // Opsional: Jika nanti tabelnya ditambah kolom gambar

    public function __construct($db) {
        $this->conn = $db;
    }

    // 1. FUNGSI CREATE (Tambah Data)
    public function create() {
        // Query SQL
        $query = "INSERT INTO " . $this->table_name . " 
                  SET project_title=:title, category=:cat, start_date=:start, 
                      end_date=:end, is_present=:present, short_description=:desc, 
                      gambar_project=:img"; // Hapus baris gambar ini jika di SQL belum ada kolomnya

        $stmt = $this->conn->prepare($query);

        // Bersihkan data (Security)
        $this->project_title = htmlspecialchars(strip_tags($this->project_title));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->short_description = htmlspecialchars(strip_tags($this->short_description));

        // Bind data (Mengisi parameter query)
        $stmt->bindParam(":title", $this->project_title);
        $stmt->bindParam(":cat", $this->category);
        $stmt->bindParam(":start", $this->start_date);
        $stmt->bindParam(":end", $this->end_date);
        $stmt->bindParam(":present", $this->is_present);
        $stmt->bindParam(":desc", $this->short_description);
        $stmt->bindParam(":img", $this->gambar_project);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 2. FUNGSI READ ONE (Ambil 1 Data untuk Edit)
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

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

    // 3. FUNGSI UPDATE (Edit Data)
    public function update() {
        $query = "UPDATE " . $this->table_name . "
                  SET project_title=:title, category=:cat, start_date=:start,
                      end_date=:end, is_present=:present, short_description=:desc,
                      gambar_project=:img
                  WHERE id=:id";

        $stmt = $this->conn->prepare($query);

        // Bind data
        $stmt->bindParam(":title", $this->project_title);
        $stmt->bindParam(":cat", $this->category);
        $stmt->bindParam(":start", $this->start_date);
        $stmt->bindParam(":end", $this->end_date);
        $stmt->bindParam(":present", $this->is_present);
        $stmt->bindParam(":desc", $this->short_description);
        $stmt->bindParam(":img", $this->gambar_project);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 4. FUNGSI DELETE (Hapus Data)
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // 5. FUNGSI HITUNG TOTAL DATA (Untuk Pagination)
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // 6. FUNGSI AMBIL DATA PAGINATION (Untuk Tampil di Tabel)
    public function readPaginated($limit, $offset) {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY start_date DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt;
    }

    // Function readAll()

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }
}
?>