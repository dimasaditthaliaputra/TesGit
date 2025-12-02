<?php
/**
 * FILE: controllers/StaffController.php
 * FUNGSI: Controller untuk menangani operasi CRUD facilities
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Facilities.php';
require_once __DIR__ . '/../helpers/functions.php';

class FacilitiesController {
    private $db;
    private $facilities;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->facilities = new Facilities($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->facilities->facility_name = sanitize($_POST['facility_name']);
            $this->facilities->quantity = sanitize($_POST['quantity']);
            $this->facilities->image_facility = sanitize($_POST['image_facility']);
            $this->facilities->description = sanitize($_POST['description']);

            // Handle file upload
            if (isset($_FILES['image_facility']) && $_FILES['image_facility']['error'] === 0) {
                $upload = uploadFile($_FILES['image_facility'], 'facilities', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->facilities->image_facility = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/facilities/index.php');
                    return;
                }
            } else {
                $this->facilities->image_facility = '';
            }

            if ($this->facilities->create()) {
                setFlashMessage('success', 'Data facilities berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data facilities!');
            }

            redirect('admin/pages/facilities/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->facilities->id_facility = $id;
            
            // Get old data
            if (!$this->facilities->readOne()) {
                setFlashMessage('danger', 'Data facilities tidak ditemukan!');
                redirect('admin/pages/facilities/index.php');
                return;
            }

            $old_foto = $this->facilities->image_facility;

            $this->facilities->facility_name = sanitize($_POST['facility_name']);
            $this->facilities->quantity = sanitize($_POST['quantity']);
            $this->facilities->image_facility = sanitize($_POST['image_facility']);
            $this->facilities->description = sanitize($_POST['description']);

            // Handle file upload
            if (isset($_FILES['image_facility']) && $_FILES['image_facility']['error'] === 0) {
                $upload = uploadFile($_FILES['image_facility'], 'facilities', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'facilities');
                    }
                    $this->facilities->image_facility = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/facilities/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->facilities->image_facility = $old_foto;
            }

            if ($this->facilities->update()) {
                setFlashMessage('success', 'Data facilities berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data facilities!');
            }

            redirect('admin/pages/facilities/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->facilities->id_facility = $id;
        
        // Get data first to delete file
        if ($this->facilities->readOne()) {
            $foto = $this->facilities->image_facility;
            
            if ($this->facilities->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'facilities');
                }
                setFlashMessage('success', 'Data facilities berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data facilities!');
            }
        } else {
            setFlashMessage('danger', 'Data facilities tidak ditemukan!');
        }

        redirect('admin/pages/facilities/index.php');
    }

    // Get all facilities
    public function getAll() {
        return $this->facilities->readAll();
    }

    // Get facilities by ID
    public function getById($id) {
        $this->facilities->id_facility = $id;
        if ($this->facilities->readOne()) {
            return [
                'id' => $this->facilities->id_facility,
                'facility_name' => $this->facilities->facility_name,
                'quantity' => $this->facilities->quantity,
                'image_facility' => $this->facilities->image_facility,
                'description' => $this->facilities->description
            ];
        }
        return null;
    }

    // Get paginated facilities
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->facilities->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $facilityList = $this->facilities->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $facilityList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>