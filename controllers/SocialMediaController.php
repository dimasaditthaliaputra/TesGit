<?php
/**
 * FILE: controllers/SocialMediaController.php
 * PURPOSE: Controller for handling social media CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/SocialMedia.php';
require_once __DIR__ . '/../helpers/functions.php';

class SocialMediaController {
    private $db;
    private $socialmedia;
    private $upload_dir = 'socialmedia'; // Specific folder for uploads

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->socialmedia = new SocialMedia($this->db);
    }

    // Handle Create Operation
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->socialmedia->name = sanitize($_POST['name']);
            $this->socialmedia->icon = sanitize($_POST['icon']);

            // Handle file upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], $this->upload_dir, ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->socialmedia->image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/socialmedia/create.php'); // Stay on the creation page with error
                    return;
                }
            } else {
                $this->socialmedia->image = '';
            }

            if ($this->socialmedia->create()) {
                setFlashMessage('success', 'Social media platform successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add social media platform.');
            }

            redirect('admin/pages/socialmedia/index.php');
        }
    }

    // Handle Update Operation
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->socialmedia->id = $id;
            
            // Get old data before updating
            if (!$this->socialmedia->readOne()) {
                setFlashMessage('danger', 'Social media data not found!');
                redirect('admin/pages/socialmedia/index.php');
                return;
            }

            $old_image = $this->socialmedia->image;

            $this->socialmedia->name = sanitize($_POST['name']);
            $this->socialmedia->icon = sanitize($_POST['icon']);

            // Handle file upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], $this->upload_dir, ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file if a new one is uploaded
                    if ($old_image) {
                        deleteFile($old_image, $this->upload_dir);
                    }
                    $this->socialmedia->image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/socialmedia/edit.php?id=' . $id);
                    return;
                }
            } else {
                // Keep the old image if no new file is uploaded
                $this->socialmedia->image = $old_image;
            }

            if ($this->socialmedia->update()) {
                setFlashMessage('success', 'Social media data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update social media data!');
            }

            redirect('admin/pages/socialmedia/index.php');
        }
    }

    // Handle Delete Operation
    public function delete($id) {
        $this->socialmedia->id = $id;
        
        // Get data first to delete the associated file
        if ($this->socialmedia->readOne()) {
            $image_to_delete = $this->socialmedia->image;
            
            if ($this->socialmedia->delete()) {
                // Delete file from disk
                if ($image_to_delete) {
                    deleteFile($image_to_delete, $this->upload_dir);
                }
                setFlashMessage('success', 'Social media data successfully deleted!');
            } else {
                setFlashMessage('danger', 'Failed to delete social media data!');
            }
        } else {
            setFlashMessage('danger', 'Social media data not found!');
        }

        redirect('admin/pages/socialmedia/index.php');
    }

    // Get all social media
    public function getAll() {
        $stmt = $this->socialmedia->readAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get social media by ID
    public function getById($id) {
        $this->socialmedia->id = $id;
        if ($this->socialmedia->readOne()) {
            return [
                'id' => $this->socialmedia->id,
                'name' => $this->socialmedia->name,
                'icon' => $this->socialmedia->icon,
                'image' => $this->socialmedia->image
            ];
        }
        return null;
    }
}
?>