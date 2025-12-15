<?php
/**
 * FILE: controllers/MemberController.php
 * PURPOSE: Controller for handling member CRUD operations and project relations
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
            
            // Get project data (make sure projects is an array)
            $project_ids = isset($_POST['projects']) && is_array($_POST['projects']) ? $_POST['projects'] : []; 
            
            // --- MAJOR FIX: Filter empty elements from hidden input ---
            $project_ids = array_filter($project_ids, fn($id) => !empty($id));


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
                // Member ID is already filled in $this->member->id after create()
                
                // Save Project Relation
                $save_projects = $this->member->saveMemberProjects($project_ids);

                if ($save_projects) {
                    setFlashMessage('success', 'Member data successfully added!');
                } else {
                    // If the relation fails, give a warning message
                    setFlashMessage('warning', 'Member data added, but failed to save project relations! Please check logs.');
                }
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
            
            // Get project data
            $project_ids = isset($_POST['projects']) && is_array($_POST['projects']) ? $_POST['projects'] : [];
            // --- MAJOR FIX: Filter empty elements from hidden input ---
            $project_ids = array_filter($project_ids, fn($id) => !empty($id));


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
                // Save Project Relation (deletes the old one, saves the new one)
                $save_projects = $this->member->saveMemberProjects($project_ids);

                if ($save_projects) {
                    setFlashMessage('success', 'Member data successfully updated!');
                } else {
                    setFlashMessage('warning', 'Member data updated, but failed to update project relations!');
                }
            } else {
                setFlashMessage('danger', 'Failed to update member data!');
            }

            redirect('admin/pages/member/index.php');
        }
    }

    // Calling the Delete Model that has already deleted the relation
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

    // Update to include Project data
    public function getById($id) {
        $this->member->id = (int)$id; // Make sure the ID is cast
        if ($this->member->readOne()) {
            $member_data = [
                'id' => $this->member->id,
                'name' => $this->member->name,
                'email' => $this->member->email,
                'phone' => $this->member->phone,
                'profile_image' => $this->member->profile_image,
                'join_date' => $this->member->join_date,
                'status' => $this->member->status,
                'projects' => $this->member->getMemberProjectIds() // Get an array of connected project IDs
            ];
            return $member_data;
        }
        return null;
    }

    // Helper: Get all projects (To fill the checklist in the form)
    public function getAllProjects() {
        return $this->member->getAllProjects();
    }
}
?>