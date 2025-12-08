<?php
/**
 * FILE: controllers/ContentController.php
 * PURPOSE: Controller for handling content CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Content.php';
require_once __DIR__ . '/../helpers/functions.php';

class ContentController {
    private $db;
    private $content;
    private $upload_dir = 'content';

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->content = new Content($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->content->content_key = sanitize($_POST['content_key']);
            $this->content->content_title = sanitize($_POST['content_title']);
            $this->content->content_description = sanitize($_POST['content_description']);
            // Removed: $this->content->last_updated = sanitize($_POST['last_updated']); // Rely on database NOW()

            // Handle file upload
            if (isset($_FILES['image_path']) && $_FILES['image_path']['error'] === 0) {
                $upload = uploadFile($_FILES['image_path'], $this->upload_dir, ['jpg', 'jpeg', 'png'], 524288);
                
                if ($upload['success']) {
                    $this->content->image_path = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/content/create.php');
                    return;
                }
            } else {
                $this->content->image_path = '';
            }

            if ($this->content->create()) {
                setFlashMessage('success', 'Content data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add content data!');
            }

            redirect('admin/pages/content/index.php');
        }
    }

    // Handle Update
    public function update($id_content) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->content->id_content = (int)$id_content;
            
            // Get old data
            if (!$this->content->readOne()) {
                setFlashMessage('danger', 'Content data not found!');
                redirect('admin/pages/content/index.php');
                return;
            }

            $old_image = $this->content->image_path;

            $this->content->content_key = sanitize($_POST['content_key']);
            $this->content->content_title = sanitize($_POST['content_title']);
            $this->content->content_description = sanitize($_POST['content_description']);
            // Removed: $this->content->last_updated = sanitize($_POST['last_updated']); // Rely on database NOW()
            
            // Handle file upload
            if (isset($_FILES['image_path']) && $_FILES['image_path']['error'] === 0) {
                $upload = uploadFile($_FILES['image_path'], $this->upload_dir, ['jpg', 'jpeg', 'png'], 524288);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_image) {
                        deleteFile($old_image, $this->upload_dir);
                    }
                    $this->content->image_path = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/content/edit.php?id=' . $id_content);
                    return;
                }
            } else {
                // Keep old image
                $this->content->image_path = $old_image;
            }

            if ($this->content->update()) {
                setFlashMessage('success', 'Content data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update content data!');
            }

            redirect('admin/pages/content/index.php');
        }
    }

    // Handle Delete
    public function delete($id_content) {
        $this->content->id_content = (int)$id_content;
        
        // Get data first to delete file
        if ($this->content->readOne()) {
            $image_to_delete = $this->content->image_path;
            
            if ($this->content->delete()) {
                // Delete file
                if ($image_to_delete) {
                    deleteFile($image_to_delete, $this->upload_dir);
                }
                setFlashMessage('success', 'Content data successfully deleted!');
            } else {
                setFlashMessage('danger', 'Failed to delete content data!');
            }
        } else {
            setFlashMessage('danger', 'Content data not found!');
        }

        redirect('admin/pages/content/index.php');
    }

    // Get all content
    public function getAll() {
        $stmt = $this->content->readAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get content by ID
    public function getById($id_content) {
        $this->content->id_content = $id_content;
        if ($this->content->readOne()) {
            return [
                'id_content' => $this->content->id_content,
                'content_key' => $this->content->content_key,
                'content_title' => $this->content->content_title,
                'content_description' => $this->content->content_description,
                'image_path' => $this->content->image_path,
                'last_updated' => $this->content->last_updated
            ];
        }
        return null;
    }
}
?>