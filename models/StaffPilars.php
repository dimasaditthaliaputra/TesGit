<?php

/**
 * FILE: models/StaffPilar.php
 */

class StaffPilars
{
    private $conn;
    private $table = 'staff_pilars';

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function readAll($staff_id)
    {
        $query = "SELECT staff_id, pilar_id FROM {$this->table} WHERE staff_id = :staff_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':staff_id', $staff_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC); // <-- FIX: return data, not boolean
    }
    

    // Ambil daftar ID Pilar yang dimiliki staff (untuk menandai checkbox)
    public function getPilarIdsByStaffId($staff_id)
    {
        $query = "SELECT pilar_id FROM " . $this->table . " WHERE staff_id = :staff_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':staff_id', $staff_id);
        $stmt->execute();

        // Kembalikan dalam bentuk array simple: [1, 3, 5]
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Update Pilar Staff (Teknik: Delete All -> Insert New)
    public function updatePilars($staff_id, $pilar_id = [])
    {
        try {
            $this->conn->beginTransaction();

            // 1. Hapus semua pilar lama milik staff ini
            $queryDel = "DELETE FROM " . $this->table . " WHERE staff_id = :staff_id";
            $stmtDel = $this->conn->prepare($queryDel);
            $stmtDel->bindParam(':staff_id', $staff_id);
            $stmtDel->execute();

            // 2. Masukkan pilar baru yang dipilih (jika ada)
            if (!empty($pilar_id)) {
                $queryIns = "INSERT INTO " . $this->table . " (staff_id, pilar_id) VALUES (:staff_id, :pilar_id)";
                $stmtIns = $this->conn->prepare($queryIns);

                foreach ($pilar_id as $pilar_id) {
                    $stmtIns->bindParam(':staff_id', $staff_id);
                    $stmtIns->bindParam(':pilar_id', $pilar_id);
                    $stmtIns->execute();
                }
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
