<?php
/**
 * FILE: controllers/StaffController.php
 * FUNGSI: Controller untuk menangani operasi CRUD equipments
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Hardware.php';
require_once __DIR__ . '/../helpers/functions.php';

class HardwareController {
    private $db;
    private $equipments;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->equipments = new Hardware($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->equipments->equipment_name = sanitize($_POST['equipment_name']);
            $this->equipments->description = sanitize($_POST['description']);
            $this->equipments->manufacture_year = sanitize($_POST['manufacture_year']);
            $this->equipments->condition = sanitize($_POST['condition']);

            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'equipments', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->equipments->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/hardware/index.php');
                    return;
                }
            } else {
                $this->equipments->image_name = '';
            }

            if ($this->equipments->create()) {
                setFlashMessage('success', 'Data equipments berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data equipments!');
            }

            redirect('admin/pages/hardware/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->equipments->id = $id;
            
            // Get old data
            if (!$this->equipments->readOne()) {
                setFlashMessage('danger', 'Data equipments tidak ditemukan!');
                redirect('admin/pages/hardware/index.php');
                return;
            }

            $old_foto = $this->equipments->image_name;

            $this->equipments->equipment_name = sanitize($_POST['equipment_name']);
            $this->equipments->description = sanitize($_POST['description']);
            $this->equipments->manufacture_year = sanitize($_POST['manufacture_year']);
            $this->equipments->condition = sanitize($_POST['condition']);

            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'equipments', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'equipments');
                    }
                    $this->equipments->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/hardware/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->equipments->image_name = $old_foto;
            }

            if ($this->equipments->update()) {
                setFlashMessage('success', 'Data equipments berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data equipments!');
            }

            redirect('admin/pages/hardware/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->equipments->id = $id;
        
        // Get data first to delete file
        if ($this->equipments->readOne()) {
            $foto = $this->equipments->image_name;
            
            if ($this->equipments->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'equipments');
                }
                setFlashMessage('success', 'Data equipments berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data equipments!');
            }
        } else {
            setFlashMessage('danger', 'Data equipments tidak ditemukan!');
        }

        redirect('admin/pages/hardware/index.php');
    }

    // Get all equipments
    public function getAll() {
        return $this->equipments->readAll();
    }

    // Get equipments by ID
    public function getById($id) {
        $this->equipments->id = $id;
        if ($this->equipments->readOne()) {
            return [
                'id' => $this->equipments->id,
                'equipment_name' => $this->equipments->equipment_name,
                'description' => $this->equipments->description,
                'image_name' => $this->equipments->image_name,
                'manufacture_year' => $this->equipments->manufacture_year,
                'condition' => $this->equipments->condition
            ];
        }
        return null;
    }

    // Get paginated equipments
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->equipments->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $hardwareList = $this->equipments->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $hardwareList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>