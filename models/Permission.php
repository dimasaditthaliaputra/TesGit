<?php
// FILE: models/Permission.php

class Permission {
    private $db;
    private $table = 'permission';
    private $view_log = 'permission_log_member';

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Get all permission records for a specific lab member using the VIEW.
     * This method fetches ALL columns from the VIEW.
     */
    public function getAllByMember($memberId) {
        $query = "SELECT 
                   *
                  FROM " . $this->view_log . " 
                  WHERE lab_member_id = :member_id
                  ORDER BY permission_date DESC, id DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':member_id', $memberId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get a single permission record by ID.
     */
    public function getById($id) {
        $query = "SELECT 
                    id, 
                    permission_date, 
                    lab_member_id,
                    permission_type, 
                    permission_reason, 
                    permission_proof, 
                    permission_status
                  FROM " . $this->view_log . " 
                  WHERE id = :id
                  LIMIT 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Insert a new permission request into the database.
     */
    public function create($memberId, $date, $type, $reason, $proofFile) {
        $status = 'Pending'; 
        
        $query = "INSERT INTO " . $this->table . " 
                  (permission_date, lab_member_id, permission_type, permission_reason, permission_proof, permission_status) 
                  VALUES 
                  (:permission_date, :lab_member_id, :permission_type, :permission_reason, :permission_proof, :permission_status)";
        
        $stmt = $this->db->prepare($query);

        $stmt->bindParam(':permission_date', $date);
        $stmt->bindParam(':lab_member_id', $memberId, PDO::PARAM_INT);
        $stmt->bindParam(':permission_type', $type);
        $stmt->bindParam(':permission_reason', $reason);
        $stmt->bindParam(':permission_proof', $proofFile);
        $stmt->bindParam(':permission_status', $status);

        return $stmt->execute();
    }
}