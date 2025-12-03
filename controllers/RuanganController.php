<?php
/**
 * FILE: controllers/StaffController.php
 * FUNGSI: Controller untuk menangani operasi CRUD ruang
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Ruangan.php';
require_once __DIR__ . '/../helpers/functions.php';

class RuanganController {
    private $db;
    private $ruang;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->ruang = new Ruangan($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->ruang->room_name = sanitize($_POST['room_name']);
            $this->ruang->location = sanitize($_POST['location']);
            $this->ruang->capacity = sanitize($_POST['capacity']);
            $status_string = sanitize($_POST['is_accessible']);
            // Convert to a value the BOOLEAN column understands (e.g., 'true' or 'false')
            $this->ruang->is_accessible = ($status_string === 'Available') ? 'Available' : 'Unavailable';

            // Handle file upload
            if (isset($_FILES['image_room']) && $_FILES['image_room']['error'] === 0) {
                $upload = uploadFile($_FILES['image_room'], 'ruang', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->ruang->image_room = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/ruang/index.php');
                    return;
                }
            } else {
                $this->ruang->image_room = '';
            }

            if ($this->ruang->create()) {
                setFlashMessage('success', 'Data ruang berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data ruang!');
            }

            redirect('admin/pages/ruang/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->ruang->id_room = $id;
            
            // Get old data
            if (!$this->ruang->readOne()) {
                setFlashMessage('danger', 'Data ruang tidak ditemukan!');
                redirect('admin/pages/ruang/index.php');
                return;
            }

            $old_foto = $this->ruang->image_room;

            $this->ruang->room_name = sanitize($_POST['room_name']);
            $this->ruang->location = sanitize($_POST['location']);
            $this->ruang->capacity = sanitize($_POST['capacity']);
            $status_string = sanitize($_POST['is_accessible']);
            // Convert to a value the BOOLEAN column understands (e.g., 'true' or 'false')
            $this->ruang->is_accessible = ($status_string === 'Available') ? 'Available' : 'Unavailable';

            // Handle file upload
            if (isset($_FILES['image_room']) && $_FILES['image_room']['error'] === 0) {
                $upload = uploadFile($_FILES['image_room'], 'ruang', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'ruang');
                    }
                    $this->ruang->image_room = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/ruang/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->ruang->image_room = $old_foto;
            }

            if ($this->ruang->update()) {
                setFlashMessage('success', 'Data ruang berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data ruang!');
            }

            redirect('admin/pages/ruang/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->ruang->id_room = $id;
        
        // Get data first to delete file
        if ($this->ruang->readOne()) {
            $foto = $this->ruang->image_room;
            
            if ($this->ruang->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'ruang');
                }
                setFlashMessage('success', 'Data ruang berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data ruang!');
            }
        } else {
            setFlashMessage('danger', 'Data ruang tidak ditemukan!');
        }

        redirect('admin/pages/ruang/index.php');
    }

    // Get all ruang
    public function getAll() {
        return $this->ruang->readAll();
    }

    // Get ruang by ID
    public function getById($id) {
        $this->ruang->id_room = $id;
        if ($this->ruang->readOne()) {
            return [
                'id_room' => $this->ruang->id_room,
                'room_name' => $this->ruang->room_name,
                'location' => $this->ruang->location,
                'capacity' => $this->ruang->capacity,
                'image_room' => $this->ruang->image_room,
                'is_accessible' => $this->ruang->is_accessible
            ];
        }
        return null;
    }

    // Get paginated ruang
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->ruang->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $ruangList = $this->ruang->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $ruangList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>