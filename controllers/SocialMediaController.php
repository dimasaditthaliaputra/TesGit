<?php
/**
 * FILE: controllers/SocialMediaController.php
 * FUNGSI: Controller untuk menangani operasi CRUD socialmedia
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/SocialMedia.php';
require_once __DIR__ . '/../helpers/functions.php';

class SocialMediaController {
    private $db;
    private $socialmedia;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->socialmedia = new SocialMedia($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->socialmedia->name = sanitize($_POST['name']);
            $this->socialmedia->icon = sanitize($_POST['icon']);

            // Handle file upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], 'socialmedia', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->socialmedia->image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/socialmedia/index.php');
                    return;
                }
            } else {
                $this->socialmedia->image = '';
            }

            if ($this->socialmedia->create()) {
                setFlashMessage('success', 'Data socialmedia berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data socialmedia!');
            }

            redirect('admin/pages/pllars/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->socialmedia->id = $id;
            
            // Get old data
            if (!$this->socialmedia->readOne()) {
                setFlashMessage('danger', 'Data socialmedia tidak ditemukan!');
                redirect('admin/pages/socialmedia/index.php');
                return;
            }

            $old_foto = $this->socialmedia->image;

            $this->socialmedia->name = sanitize($_POST['name']);
            $this->socialmedia->icon = sanitize($_POST['icon']);

            // Handle file upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                $upload = uploadFile($_FILES['image'], 'socialmedia', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'socialmedia');
                    }
                    $this->socialmedia->image = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/socialmedia/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->socialmedia->image = $old_foto;
            }

            if ($this->socialmedia->update()) {
                setFlashMessage('success', 'Data socialmedia berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data socialmedia!');
            }

            redirect('admin/pages/socialmedia/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->socialmedia->id = $id;
        
        // Get data first to delete file
        if ($this->socialmedia->readOne()) {
            $foto = $this->socialmedia->image;
            
            if ($this->socialmedia->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'socialmedia');
                }
                setFlashMessage('success', 'Data socialmedia berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data socialmedia!');
            }
        } else {
            setFlashMessage('danger', 'Data socialmedia tidak ditemukan!');
        }

        redirect('admin/pages/socialmedia/index.php');
    }

    // Get all socialmedia
    public function getAll() {
        return $this->socialmedia->readAll();
    }

    // Get socialmedia by ID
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