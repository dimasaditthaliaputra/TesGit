<?php
/**
 * FILE: app/models/Booking.php
 * FUNGSI: Model untuk mengelola data booking (Sesuai Controller)
 */

class Booking {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // =================================================================
    // BAGIAN RUANGAN (Tabel: tbl_booking_ruangan & lab_rooms)
    // =================================================================

    // 1. Ambil data berdasarkan status (Dipanggil oleh getManageData/getStatusData)
    public function getRoomBookingsByStatus($status) {
        $query = "SELECT b.*, r.room_name 
                  FROM booking_ruangan b
                  JOIN lab_rooms r ON b.id_room = r.id_room
                  WHERE b.status_booking = :status
                  ORDER BY b.tgl_mulai_pinjam DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt;
    }

    // 2. Ambil riwayat (Selesai/Ditolak)
    public function getRoomBookingHistory() {
        $query = "SELECT b.*, r.room_name 
                  FROM booking_ruangan b
                  JOIN lab_rooms r ON b.id_room = r.id_room
                  WHERE b.status_booking IN ('Ditolak', 'Selesai')
                  ORDER BY b.tgl_mulai_pinjam DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // 3. Update Status Ruangan
    public function updateStatusRuangan($id, $status) {
        $query = "UPDATE booking_ruangan 
                  SET status_booking = :status 
                  WHERE id_booking_ruang = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // =================================================================
    // BAGIAN ALAT (Tabel: tbl_booking_alat & equipments)
    // =================================================================

    // 4. Ambil data berdasarkan status
    public function getAlatBookingsByStatus($status) {
        $query = "SELECT b.*, e.equipment_name 
                  FROM booking_alat b
                  JOIN equipments e ON b.id_equipment = e.id
                  WHERE b.status_booking = :status
                  ORDER BY b.tgl_pinjam DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->execute();
        return $stmt;
    }

    // 5. Ambil riwayat alat
    public function getAlatBookingHistory() {
        $query = "SELECT b.*, e.equipment_name 
                  FROM booking_alat b
                  JOIN equipments e ON b.id_equipment = e.id
                  WHERE b.status_booking IN ('Ditolak', 'Dikembalikan')
                  ORDER BY b.tgl_pinjam DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // 6. Approve Alat (Menggunakan Stored Procedure untuk kurangi stok)
    public function approveAlat($id) {
        // SP ini mengembalikan text (misal: 'SUKSES' atau 'GAGAL: STOK...')
        $query = "SELECT sp_approve_alat_booking(:id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        if ($stmt->execute()) {
            return $stmt->fetchColumn(); 
        }
        return false;
    }

    // 7. Reject Alat (Menggunakan Stored Procedure)
    public function rejectAlat($id) {
        $query = "SELECT sp_reject_alat_booking(:id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // 8. Return Alat (Menggunakan SP untuk kembalikan stok)
    public function returnAlat($id) {
        $query = "SELECT sp_return_alat_booking(:id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>