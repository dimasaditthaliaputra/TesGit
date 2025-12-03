<?php
/**
 * FILE: controllers/MemberController.php
 * FUNGSI: Controller untuk menangani operasi CRUD member (DIREVISI)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/../helpers/functions.php';

class MemberController {
    private $db;
    private $member;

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
            // Menggunakan Null Coalescing Operator untuk field yang mungkin tidak ada
            $this->member->profile_image = sanitize($_POST['profile_image'] ?? ''); 
            $this->member->join_date = sanitize($_POST['join_date']);
            $this->member->status = sanitize($_POST['status']);
            $this->member->user_id = sanitize($_POST['user_id'] ?? '');

            // Handle file upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], 'member', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->member->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/member/index.php');
                    return;
                }
            } else {
                $this->member->profile_image = '';
            }

            if ($this->member->create()) {
                setFlashMessage('success', 'Data member berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data member!');
            }

            redirect('admin/pages/member/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ID sudah disanitasi di edit.php, tapi pastikan juga
            $this->member->id = (int)$id; 
            
            // Get old data
            if (!$this->member->readOne()) {
                setFlashMessage('danger', 'Data member tidak ditemukan!');
                redirect('admin/pages/member/index.php');
                return;
            }

            $old_foto = $this->member->profile_image;

            $this->member->name = sanitize($_POST['name']);
            $this->member->email = sanitize($_POST['email']);
            $this->member->phone = sanitize($_POST['phone']);
            
            // Perbaikan: Gunakan Null Coalescing Operator untuk mencegah Undefined array key
            // Jika field inputan file 'profile_image' tidak ada, ambil dari POST field (jika ada) atau string kosong
            // Catatan: Biasanya profile_image tidak ada di $_POST jika menggunakan $_FILES
            $this->member->profile_image = sanitize($_POST['profile_image'] ?? '');
            
            $this->member->join_date = sanitize($_POST['join_date']);
            $this->member->status = sanitize($_POST['status']);
            
            // Perbaikan: Gunakan Null Coalescing Operator untuk mencegah Undefined array key
            $this->member->user_id = sanitize($_POST['user_id'] ?? '');

            // Handle file upload
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                $upload = uploadFile($_FILES['profile_image'], 'member', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'member');
                    }
                    $this->member->profile_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/member/index.php');
                    return;
                }
            } else {
                // Keep old foto (gunakan $old_foto yang sudah diambil)
                $this->member->profile_image = $old_foto;
            }

            if ($this->member->update()) {
                setFlashMessage('success', 'Data member berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data member!');
            }

            redirect('admin/pages/member/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->member->id = (int)$id; // Ensure ID is cast to integer for security
        
        // Get data first to delete file
        if ($this->member->readOne()) {
            $foto = $this->member->profile_image;
            
            if ($this->member->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'member');
                }
                setFlashMessage('success', 'Data member berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data member!');
            }
        } else {
            setFlashMessage('danger', 'Data member tidak ditemukan!');
        }

        redirect('admin/pages/member/index.php');
    }

    // Get all member
    public function getAll() {
        return $this->member->readAll();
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
                'status' => $this->member->status,
                'user' => $this->member->user_id
            ];
        }
        return null;
    }

    // Get paginated member
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->member->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $memberList = $this->member->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $memberList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>