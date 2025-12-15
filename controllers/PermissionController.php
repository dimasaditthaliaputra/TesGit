<?php
// FILE: controllers/PermissionController.php

require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../models/Permission.php';
require_once __DIR__ . '/../helpers/functions.php'; // For sanitize() and redirect()

class PermissionController {
    private $model;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->model = new Permission($db);
    }

    /**
     * Handle the submission of a new permission request.
     */
    public function submitPermission($memberId) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('member/pages/permission/index.php?error=Invalid request method.');
            return;
        }

        $date = sanitize($_POST['permission_date'] ?? '');
        $type = sanitize($_POST['permission_type'] ?? '');
        $reason = sanitize($_POST['permission_reason'] ?? '');

        // File upload handling
        $proofFile = null;
        if (isset($_FILES['permission_proof']) && $_FILES['permission_proof']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['permission_proof'];
            $target_dir = __DIR__ . '/../uploads/permission_proofs/';
            
            // Ensure directory exists
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            // File naming is correct: {memberId}_{timestamp}.{ext}
            $fileName = $memberId . '_' . date('YmdHis') . '.' . $extension;
            $target_file = $target_dir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $proofFile = $fileName;
            } else {
                redirect('member/pages/permission/index.php?error=File upload failed.');
                return;
            }
        } else {
            redirect('member/pages/permission/index.php?error=Proof document is required.');
            return;
        }

        // Validation
        if (empty($date) || empty($type) || empty($reason) || empty($proofFile)) {
            if ($proofFile && file_exists($target_dir . $proofFile)) {
                unlink($target_dir . $proofFile);
            }
            redirect('member/pages/permission/index.php?error=Missing required fields.');
            return;
        }

        $valid_types = ['Sick', 'Permission'];
        if (!in_array($type, $valid_types)) {
            redirect('member/pages/permission/index.php?error=Invalid permission type.');
            return;
        }


        // Save to DB
        if ($this->model->create($memberId, $date, $type, $reason, $proofFile)) {
            redirect('member/pages/permission/logPermission.php?success=Permission request submitted successfully.');
        } else {
            if ($proofFile && file_exists($target_dir . $proofFile)) {
                unlink($target_dir . $proofFile);
            }
            redirect('member/pages/permission/index.php?error=Failed to submit permission request.');
        }
    }

    /**
     * Get all permission records for a member to display in a DataTable.
     */
    public function getAllPermissionsByMemberId($memberId) {
        // Calls the model method to get all records for a member
        return $this->model->getAllByMember($memberId);
    }

    /**
     * Get single permission detail by ID, while ensuring it belongs to the member.
     */
    public function getSinglePermissionDetails($permissionId, $memberId) {
        $details = $this->model->getById($permissionId);

        // Security check: Ensure the requested permission belongs to the logged-in member
        if ($details && $details['lab_member_id'] == $memberId) {
            return $details;
        }
        return false;
    }
}