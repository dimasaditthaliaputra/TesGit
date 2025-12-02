<?php
/**
 * FILE: controllers/StaffController.php
 * FUNGSI: Controller untuk menangani operasi CRUD content
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Content.php';
require_once __DIR__ . '/../helpers/functions.php';

class ContentController {
    private $db;
    private $content;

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
            $this->content->last_updated = sanitize($_POST['last_updated']);

            // Handle file upload

            if ($this->content->create()) {
                setFlashMessage('success', 'Data content berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data content!');
            }

            redirect('admin/pages/content/index.php');
        }
    }

    // Handle Update
    public function update($id_content) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->content->id_content = $id_content;
            
            // Get old data
            if (!$this->content->readOne()) {
                setFlashMessage('danger', 'Data content tidak ditemukan!');
                redirect('admin/pages/content/index.php');
                return;
            }

            $this->content->content_key = sanitize($_POST['content_key']);
            $this->content->content_title = sanitize($_POST['content_title']);
            $this->content->content_description = sanitize($_POST['content_description']);
            $this->content->last_updated = sanitize($_POST['last_updated']);

            // Handle file upload
            if ($this->content->update()) {
                setFlashMessage('success', 'Data content berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data content!');
            }

            redirect('admin/pages/content/index.php');
        }
    }

    // Handle Delete
    public function delete($id_content) {
        $this->content->id_content = $id_content;
        
        // Get data first to delete file
        if ($this->content->readOne()) {
            $foto = $this->content->content_description;
            
            if ($this->content->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'content');
                }
                setFlashMessage('success', 'Data content berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data content!');
            }
        } else {
            setFlashMessage('danger', 'Data content tidak ditemukan!');
        }

        redirect('admin/pages/content/index.php');
    }

    // Get all content
    public function getAll() {
        return $this->content->readAll();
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
                'last_updated' => $this->content->last_updated
            ];
        }
        return null;
    }

    // Get paginated content
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->content->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $contentList = $this->content->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $contentList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>