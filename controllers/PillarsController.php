<?php
/**
 * FILE: controllers/StaffController.php
 * FUNGSI: Controller untuk menangani operasi CRUD pillars
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Pilars.php';
require_once __DIR__ . '/../helpers/functions.php';

class PillarsController {
    private $db;
    private $pillars;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->pillars = new Pilars($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->pillars->title = sanitize($_POST['title']);
            $this->pillars->description = sanitize($_POST['description']);

            // Handle file upload
            if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] === 0) {
                $upload = uploadFile($_FILES['icon_image'], 'pillars', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->pillars->icon_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/pilars/index.php');
                    return;
                }
            } else {
                $this->pillars->icon_image = '';
            }

            if ($this->pillars->create()) {
                setFlashMessage('success', 'Data pillars berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data pillars!');
            }

            redirect('admin/pages/pilars/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->pillars->id = $id;
            
            // Get old data
            if (!$this->pillars->readOne()) {
                setFlashMessage('danger', 'Data pillars tidak ditemukan!');
                redirect('admin/pages/pilars/index.php');
                return;
            }

            $old_foto = $this->pillars->icon_image;

            $this->pillars->title = sanitize($_POST['title']);
            $this->pillars->description = sanitize($_POST['description']);

            // Handle file upload
            if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] === 0) {
                $upload = uploadFile($_FILES['icon_image'], 'pillars', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'pillars');
                    }
                    $this->pillars->icon_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/pilars/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->pillars->icon_image = $old_foto;
            }

            if ($this->pillars->update()) {
                setFlashMessage('success', 'Data pillars berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data pillars!');
            }

            redirect('admin/pages/pilars/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->pillars->id = $id;
        
        // Get data first to delete file
        if ($this->pillars->readOne()) {
            $foto = $this->pillars->icon_image;
            
            if ($this->pillars->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'pillars');
                }
                setFlashMessage('success', 'Data pillars berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data pillars!');
            }
        } else {
            setFlashMessage('danger', 'Data pillars tidak ditemukan!');
        }

        redirect('admin/pages/pilars/index.php');
    }

    // Get all pillars
    public function getAll() {
        return $this->pillars->readAll();
    }

    // Get pillars by ID
    public function getById($id) {
        $this->pillars->id = $id;
        if ($this->pillars->readOne()) {
            return [
                'id' => $this->pillars->id,
                'title' => $this->pillars->title,
                'icon_image' => $this->pillars->icon_image,
                'description' => $this->pillars->description
            ];
        }
        return null;
    }

    // Get paginated pillars
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->pillars->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $pillarsList = $this->pillars->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $pillarsList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>