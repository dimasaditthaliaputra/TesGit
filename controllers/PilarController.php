<?php
/**
 * FILE: controllers/PilarController.php
 * FUNCTION: Controller to handle pilar CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Pilar.php';
require_once __DIR__ . '/../helpers/functions.php';

class PilarController {
    private $db;
    private $pilar;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->pilar = new Pilar($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->pilar->title = sanitize($_POST['title']);
            $this->pilar->description = sanitize($_POST['description']);

            // Handle file upload
            if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] === 0) {
                // File size validation (2MB is 2097152 bytes) is handled by frontend, but good to check on server too
                if ($_FILES['icon_image']['size'] > 2097152) {
                    setFlashMessage('danger', 'File size is too large! Maximum 2MB.');
                    redirect('admin/pages/pilar/create.php'); 
                    return;
                }
                
                $upload = uploadFile($_FILES['icon_image'], 'pilar', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->pilar->icon_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/pilar/create.php');
                    return;
                }
            } else {
                $this->pilar->icon_image = '';
            }

            if ($this->pilar->create()) {
                setFlashMessage('success', 'Pilar data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add pilar data!');
            }

            redirect('admin/pages/pilar/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->pilar->id = $id;
            
            // Get old data
            if (!$this->pilar->readOne()) {
                setFlashMessage('danger', 'Pilar data not found!');
                redirect('admin/pages/pilar/index.php');
                return;
            }

            $old_image = $this->pilar->icon_image;

            $this->pilar->title = sanitize($_POST['title']);
            $this->pilar->description = sanitize($_POST['description']);

            // Handle file upload
            if (isset($_FILES['icon_image']) && $_FILES['icon_image']['error'] === 0) {
                 // File size validation (2MB is 2097152 bytes)
                if ($_FILES['icon_image']['size'] > 2097152) {
                    setFlashMessage('danger', 'File size is too large! Maximum 2MB.');
                    redirect('admin/pages/pilar/edit.php?id=' . $id);
                    return;
                }
                
                $upload = uploadFile($_FILES['icon_image'], 'pilar', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_image) {
                        deleteFile($old_image, 'pilar');
                    }
                    $this->pilar->icon_image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/pilar/edit.php?id=' . $id);
                    return;
                }
            } else {
                // Keep old image
                $this->pilar->icon_image = $old_image;
            }

            if ($this->pilar->update()) {
                setFlashMessage('success', 'Pilar data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update pilar data!');
            }

            redirect('admin/pages/pilar/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->pilar->id = $id;
        
        // Get data first to delete file
        if ($this->pilar->readOne()) {
            $image = $this->pilar->icon_image;
            
            if ($this->pilar->delete()) {
                // Delete file
                if ($image) {
                    deleteFile($image, 'pilar');
                }
                setFlashMessage('success', 'Pilar data successfully deleted!');
            } else {
                setFlashMessage('danger', 'Failed to delete pilar data!');
            }
        } else {
            setFlashMessage('danger', 'Pilar data not found!');
        }

        redirect('admin/pages/pilar/index.php');
    }

    // Get all pilar (Needed by getAll.php for DataTables)
    public function getAll() {
        return $this->pilar->readAll();
    }

    // Get pilar by ID (Needed for Edit/Update page)
    public function getById($id) {
        $this->pilar->id = $id;
        if ($this->pilar->readOne()) {
            return [
                'id' => $this->pilar->id,
                'title' => $this->pilar->title,
                'icon_image' => $this->pilar->icon_image,
                'description' => $this->pilar->description
            ];
        }
        return null;
    }
}