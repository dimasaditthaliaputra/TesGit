<?php
/**
 * FILE: models/Member.php
 * PURPOSE: Model for managing lab member data, including project relations.
 */

class Member {
    private $conn;
    private $table = 'lab_member';
    private $project_table = 'projects'; // Tabel Proyek
    private $member_project_table = 'projects_member'; // Tabel Perantara (Sesuai ERD: projects_member)

    public $id;
    public $name;
    public $email;
    public $phone;
    public $profile_image;
    public $join_date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  (name, email, phone, profile_image, join_date, status) 
                  VALUES (:name, :email, :phone, :profile_image, :join_date, :status) 
                  RETURNING id";

        $stmt = $this->conn->prepare($query);

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':join_date', $this->join_date);
        $stmt->bindParam(':status', $this->status);

        if ($stmt->execute()) {
            $row = $stmt->fetch();
            $this->id = $row['id'];
            return true;
        }
        
        // Error logging
        // error_log("Member CREATE failed: " . json_encode($stmt->errorInfo()));

        return false;
    }

    // Read all
    public function readAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read one
    public function readOne() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id);
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row) {
            $this->name = $row['name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->profile_image = $row['profile_image'];
            $this->join_date = $row['join_date'];
            $this->status = $row['status'];
            return true;
        }

        return false;
    }

    // Update
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name = :name,
                      email = :email,
                      phone = :phone,
                      profile_image = :profile_image,
                      join_date = :join_date,
                      status = :status
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        // Bind values
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':phone', $this->phone);
        $stmt->bindParam(':profile_image', $this->profile_image);
        $stmt->bindParam(':join_date', $this->join_date);
        $stmt->bindParam(':status', $this->status);

        // Binding ID as INT
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete (Update untuk menghapus relasi proyek juga)
    public function delete() {
        // Hapus relasi proyek terlebih dahulu (CASCADE pada DB lebih baik, tapi ini memastikan)
        $this->deleteMemberProjects();

        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Count all
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    // === Project Relation Methods ===

    // 1. Dapatkan semua proyek yang tersedia
    public function getAllProjects() {
        $query = "SELECT id, project_title FROM " . $this->project_table . " ORDER BY project_title ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // 2. Dapatkan ID proyek yang sudah terhubung dengan anggota
    public function getMemberProjectIds() {
        // Menyesuaikan dengan kolom 'lab_member_id'
        $query = "SELECT project_id FROM " . $this->member_project_table . " WHERE lab_member_id = :member_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':member_id', $this->id, PDO::PARAM_INT);
        $stmt->execute();
        // Mengembalikan array ID saja [1, 5, 8]
        return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'project_id');
    }

    // 3. Hapus semua relasi proyek untuk anggota ini
    public function deleteMemberProjects() {
        // Menyesuaikan dengan kolom 'lab_member_id'
        $query = "DELETE FROM " . $this->member_project_table . " WHERE lab_member_id = :member_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':member_id', $this->id, PDO::PARAM_INT);
        $stmt->execute();
        return true;
    }

    // 4. Simpan relasi proyek
    public function saveMemberProjects(array $project_ids) {
        // $project_ids diasumsikan sudah bersih dari elemen kosong karena sudah difilter di Controller.

        $this->conn->beginTransaction();
        try {
            // Hapus yang lama
            $this->deleteMemberProjects();
            
            if (empty($project_ids)) {
                 $this->conn->commit();
                 return true; 
            }

            foreach ($project_ids as $project_id) {
                // Menyesuaikan dengan kolom 'lab_member_id' dan 'project_id'
                $insert_query = "INSERT INTO " . $this->member_project_table . " (lab_member_id, project_id) VALUES (:member_id, :project_id)";
                $insert_stmt = $this->conn->prepare($insert_query);
                
                // Binding sebagai INT
                $insert_stmt->bindParam(':member_id', $this->id, PDO::PARAM_INT);
                // Pastikan project_id juga di-sanitize/cast ke INT
                $pid = (int)$project_id;
                $insert_stmt->bindParam(':project_id', $pid, PDO::PARAM_INT);
                
                if (!$insert_stmt->execute()) {
                    // error_log("Project INSERT failed: " . json_encode($insert_stmt->errorInfo()));
                    $this->conn->rollBack();
                    return false;
                }
            }
            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            // error_log("Failed to save member projects: " . $e->getMessage());
            return false;
        }
    }
}
?>