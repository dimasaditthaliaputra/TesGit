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
            
            // Ambil data proyek (pastikan projects adalah array)
            $project_ids = isset($_POST['projects']) && is_array($_POST['projects']) ? $_POST['projects'] : []; 
            
            // --- PERBAIKAN UTAMA: Filter elemen kosong dari hidden input ---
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
                // Member ID sudah terisi di $this->member->id setelah create()
                
                // Simpan Relasi Proyek
                $save_projects = $this->member->saveMemberProjects($project_ids);

                if ($save_projects) {
                    setFlashMessage('success', 'Member data successfully added!');
                } else {
                    // Jika relasi gagal, berikan pesan warning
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
            
            // Ambil data proyek
            $project_ids = isset($_POST['projects']) && is_array($_POST['projects']) ? $_POST['projects'] : [];
            // --- PERBAIKAN UTAMA: Filter elemen kosong dari hidden input ---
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
                // Simpan Relasi Proyek (menghapus yang lama, menyimpan yang baru)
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

    // Handle Delete (Memanggil Model Delete yang sudah menghapus relasi)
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

    // Get member by ID (Update untuk memasukkan Project data)
    public function getById($id) {
        $this->member->id = (int)$id; // Pastikan ID di-cast
        if ($this->member->readOne()) {
            $member_data = [
                'id' => $this->member->id,
                'name' => $this->member->name,
                'email' => $this->member->email,
                'phone' => $this->member->phone,
                'profile_image' => $this->member->profile_image,
                'join_date' => $this->member->join_date,
                'status' => $this->member->status,
                'projects' => $this->member->getMemberProjectIds() // Ambil array ID proyek yang sudah terhubung
            ];
            return $member_data;
        }
        return null;
    }

    // Helper: Get all projects (Untuk mengisi checklist di form)
    public function getAllProjects() {
        return $this->member->getAllProjects();
    }
}
?>