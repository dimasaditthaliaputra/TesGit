<?php
/**
 * FILE: controllers/FacilitiesController.php
 * PURPOSE: Controller for handling facilities CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Facilities.php';
require_once __DIR__ . '/../helpers/functions.php';

class FacilitiesController {
    private $db;
    private $facilities;
    private $upload_dir = 'facilities'; // Upload directory for images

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
            $this->facilities->description = sanitize($_POST['description']);
            
            // Handle file upload (Max 500KB based on form scripts)
            if (isset($_FILES['image_facility']) && $_FILES['image_facility']['error'] === 0) {
                // Assuming uploadFile takes max file size as optional 4th argument (524288 bytes = 500KB)
                $upload = uploadFile($_FILES['image_facility'], $this->upload_dir, ['jpg', 'jpeg', 'png'], 524288);
                
                if ($upload['success']) {
                    $this->facilities->image_facility = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/facilities/create.php'); // Redirect back to create page on error
                    return;
                }
            } else {
                $this->facilities->image_facility = '';
            }

            if ($this->facilities->create()) {
                setFlashMessage('success', 'Facility data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add facility data!');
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
                setFlashMessage('danger', 'Facility data not found!');
                redirect('admin/pages/facilities/index.php');
                return;
            }

            $old_image = $this->facilities->image_facility;

            $this->facilities->facility_name = sanitize($_POST['facility_name']);
            $this->facilities->quantity = sanitize($_POST['quantity']);
            $this->facilities->description = sanitize($_POST['description']);
            
            // Handle file upload
            if (isset($_FILES['image_facility']) && $_FILES['image_facility']['error'] === 0) {
                $upload = uploadFile($_FILES['image_facility'], $this->upload_dir, ['jpg', 'jpeg', 'png'], 524288);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_image) {
                        deleteFile($old_image, $this->upload_dir);
                    }
                    $this->facilities->image_facility = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/facilities/edit.php?id=' . $id); // Redirect back to edit page on error
                    return;
                }
            } else {
                // Keep old image
                $this->facilities->image_facility = $old_image;
            }

            if ($this->facilities->update()) {
                setFlashMessage('success', 'Facility data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update facility data!');
            }

            redirect('admin/pages/facilities/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->facilities->id_facility = $id;
        
        // Get data first to delete file
        if ($this->facilities->readOne()) {
            $image_to_delete = $this->facilities->image_facility;
            
            if ($this->facilities->delete()) {
                // Delete file
                if ($image_to_delete) {
                    deleteFile($image_to_delete, $this->upload_dir);
                }
                setFlashMessage('success', 'Facility data successfully deleted!');
            } else {
                setFlashMessage('danger', 'Failed to delete facility data!');
            }
        } else {
            setFlashMessage('danger', 'Facility data not found!');
        }

        redirect('admin/pages/facilities/index.php');
    }

    // Get all facilities
    public function getAll() {
        $stmt = $this->facilities->readAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get facilities by ID
    public function getById($id) {
        $this->facilities->id_facility = $id;
        if ($this->facilities->readOne()) {
            return [
                'id_facility' => $this->facilities->id_facility,
                'facility_name' => $this->facilities->facility_name,
                'quantity' => $this->facilities->quantity,
                'image_facility' => $this->facilities->image_facility,
                'description' => $this->facilities->description
            ];
        }
        return null;
    }
}
?>