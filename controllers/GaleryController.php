<?php
/**
 * FILE: controllers/GalleryController.php
 * FUNCTION: Controller for handling gallery CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Galery.php';
require_once __DIR__ . '/../helpers/functions.php';

class GaleryController {
    private $db;
    private $galery;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->galery = new Galery($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->galery->title = sanitize($_POST['title']);
            $this->galery->description = sanitize($_POST['description']);
            $this->galery->media_type = sanitize($_POST['media_type']);
            $this->galery->media_name = sanitize($_POST['media_name']);
            $this->galery->upload_date = sanitize($_POST['upload_date']);

            // Handle file upload
            if (isset($_FILES['media_type']) && $_FILES['media_type']['error'] === 0) {
                $upload = uploadFile($_FILES['media_type'], 'galery', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->galery->media_type = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/galery/index.php');
                    return;
                }
            } else {
                $this->galery->media_type = '';
            }

            if ($this->galery->create()) {
                setFlashMessage('success', 'Gallery data added successfully!');
            } else {
                setFlashMessage('danger', 'Failed to add gallery data!');
            }

            redirect('admin/pages/galery/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->galery->id = $id;
            
            // Get old data
            if (!$this->galery->readOne()) {
                setFlashMessage('danger', 'Gallery data not found!');
                redirect('admin/pages/galery/index.php');
                return;
            }

            $old_foto = $this->galery->media_type;

            $this->galery->title = sanitize($_POST['title']);
            $this->galery->description = sanitize($_POST['description']);
            $this->galery->media_type = sanitize($_POST['media_type']);
            $this->galery->media_name = sanitize($_POST['media_name']);
            $this->galery->upload_date = sanitize($_POST['upload_date']);

            // Handle file upload
            if (isset($_FILES['media_type']) && $_FILES['media_type']['error'] === 0) {
                $upload = uploadFile($_FILES['media_type'], 'galery', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'galery');
                    }
                    $this->galery->media_type = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/galery/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->galery->media_type = $old_foto;
            }

            if ($this->galery->update()) {
                setFlashMessage('success', 'Gallery data updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update gallery data!');
            }

            redirect('admin/pages/galery/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->galery->id = $id;
        
        // Get data first to delete file
        if ($this->galery->readOne()) {
            $foto = $this->galery->media_type;
            
            if ($this->galery->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'galery');
                }
                setFlashMessage('success', 'Gallery data deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete gallery data!');
            }
        } else {
            setFlashMessage('danger', 'Gallery data not found!');
        }

        redirect('admin/pages/galery/index.php');
    }

    // Get all galery
    public function getAll() {
        return $this->galery->readAll();
    }

    // Get galery by ID
    public function getById($id) {
        $this->galery->id = $id;
        if ($this->galery->readOne()) {
            return [
                'id' => $this->galery->id,
                'title' => $this->galery->title,
                'description' => $this->galery->description,
                'media_type' => $this->galery->media_type,
                'media_name' => $this->galery->media_name,
                'upload_date' => $this->galery->upload_date
            ];
        }
        return null;
    }

    // Get paginated galery
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->galery->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $galeryList = $this->galery->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $galeryList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>