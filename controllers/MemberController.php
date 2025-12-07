<?php
/**
 * FILE: controllers/MemberController.php
 * PURPOSE: Controller for handling member CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/../helpers/functions.php';

class MemberController {
    private $db;
    private $member;
    private $upload_dir = 'member';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->member = new Member($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->member->name = sanitize($_POST['name']);
            $this->member->email = sanitize($_POST['email']);
            $this->member->phone = sanitize($_POST['phone']);
            $this->member->join_date = sanitize($_POST['join_date']);
            $this->member->status = sanitize($_POST['status']);

            // Handle file upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], $this->upload_dir, ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->member->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/member/create.php'); 
                    return;
                }
            } else {
                $this->member->profile_image = '';
            }

            if ($this->member->create()) {
                setFlashMessage('success', 'Member data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add member data!');
            }

            redirect('admin/pages/member/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->member->id = (int)$id; 
            
            // Get old data
            if (!$this->member->readOne()) {
                setFlashMessage('danger', 'Member data not found!');
                redirect('admin/pages/member/index.php');
                return;
            }

            $old_image = $this->member->profile_image;

            $this->member->name = sanitize($_POST['name']);
            $this->member->email = sanitize($_POST['email']);
            $this->member->phone = sanitize($_POST['phone']);
            $this->member->join_date = sanitize($_POST['join_date']);
            $this->member->status = sanitize($_POST['status']);

            // Handle file upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], $this->upload_dir, ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_image) {
                        deleteFile($old_image, $this->upload_dir);
                    }
                    $this->member->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/member/edit.php?id=' . $id);
                    return;
                }
            } else {
                // Keep old image
                $this->member->profile_image = $old_image;
            }

            if ($this->member->update()) {
                setFlashMessage('success', 'Member data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update member data!');
            }

            redirect('admin/pages/member/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->member->id = (int)$id; 
        
        // Get data first to delete file
        if ($this->member->readOne()) {
            $image_to_delete = $this->member->profile_image;
            
            if ($this->member->delete()) {
                // Delete file
                if ($image_to_delete) {
                    deleteFile($image_to_delete, $this->upload_dir);
                }
                setFlashMessage('success', 'Member data successfully deleted!');
            } else {
                setFlashMessage('danger', 'Failed to delete member data!');
            }
        } else {
            setFlashMessage('danger', 'Member data not found!');
        }

        redirect('admin/pages/member/index.php');
    }

    // Get all member data (used for DataTables AJAX)
    public function getAll() {
        $stmt = $this->member->readAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get member by ID
    public function getById($id) {
        $this->member->id = $id;
        if ($this->member->readOne()) {
            return [
                'id' => $this->member->id,
                'name' => $this->member->name,
                'email' => $this->member->email,
                'phone' => $this->member->phone,
                'profile_image' => $this->member->profile_image,
                'join_date' => $this->member->join_date,
                'status' => $this->member->status
            ];
        }
        return null;
    }
}
?>