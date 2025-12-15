<?php

/**
 * FILE: controllers/NewsController.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/News.php';
require_once __DIR__ . '/../helpers/functions.php';

class NewsController
{
    private $db;
    private $news;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->news = new News($this->db);
    }

    // Handle Create
    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $this->news->title = sanitize($_POST['title']);

            // 3. IMPORTANT: Get Content AS IS (Raw HTML for Summernote)
            // DO NOT use sanitize() or strip_tags() here
            $this->news->content = $_POST['content'];

            // 4. IMPORTANT: Date created automatically
            $this->news->publish_date = date('Y-m-d H:i:s');
            $this->news->is_publish = isset($_POST['is_publish']) ? 1 : 0;

            // 4. Get Author ID from SESSION (Not from POST Form)
            $this->news->created_by = $_SESSION['id'];

            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'news', ['jpg', 'jpeg', 'png']);
                if ($upload['success']) {
                    $this->news->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    header("Location: " . ADMIN_URL . "pages/news/create.php");
                    return;
                }
            } else {
                $this->news->image_name = '';
            }

            if ($this->news->create()) {
                setFlashMessage('success', 'News added successfully!');
                header("Location: " . ADMIN_URL . "pages/news/index.php");
            } else {
                setFlashMessage('danger', 'Failed to save to database! Check the Model.');
                header("Location: " . ADMIN_URL . "pages/news/create.php");
            }
            exit;
        }
    }

    // Handle Update
    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->news->id = $id;
            if (!isset($_SESSION['id'])) {
                header("Location: " . ADMIN_URL . "pages/auth/login.php");
                return;
            }

            if (!$this->news->readOne()) {
                setFlashMessage('danger', 'News data not found!');
                header("Location: " . ADMIN_URL . "pages/news/index.php");
                return;
            }

            $old_foto = $this->news->image_name;

            $this->news->title = sanitize($_POST['title']);

            // 5. IMPORTANT: Do not sanitize Content Update either
            $this->news->content = $_POST['content'];

            $this->news->publish_date = date('Y-m-d H:i:s');
            $this->news->is_publish = isset($_POST['is_publish']) ? 1 : 0;

            $this->news->created_by = $_SESSION['id'];

            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'news', ['jpg', 'jpeg', 'png']);
                if ($upload['success']) {
                    if ($old_foto) deleteFile($old_foto, 'news');
                    $this->news->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    header("Location: " . ADMIN_URL . "pages/news/edit.php?id=" . $id);
                    return;
                }
            } else {
                $this->news->image_name = $old_foto;
            }

            if ($this->news->update()) {
                setFlashMessage('success', 'News updated successfully!');
            } else {
                setFlashMessage('danger', 'Failed to update news!');
            }

            header("Location: " . ADMIN_URL . "pages/news/index.php");
            exit;
        }
    }

    // ... (The delete, getAll, etc. functions remain the same as the old file) ...
    public function delete($id)
    {
        $this->news->id = $id;
        if ($this->news->readOne()) {
            $foto = $this->news->image_name;
            if ($this->news->delete()) {
                if ($foto) deleteFile($foto, 'news');
                setFlashMessage('success', 'News deleted successfully!');
            } else {
                setFlashMessage('danger', 'Failed to delete news!');
            }
        }
        header("Location: " . ADMIN_URL . "pages/news/index.php");
    }

    public function getPaginated($page = 1, $limit = 10)
    {
        $total = $this->news->countAll();
        $pagination = paginate($total, $limit, $page);
        $newsList = $this->news->readPaginated($limit, $pagination['offset']);
        return ['data' => $newsList, 'pagination' => $pagination, 'total' => $total];
    }

    public function getById($id)
    {
        $this->news->id = $id;
        if ($this->news->readOne()) {
            // Return as OBJECT (not array) to match your edit.php view
            return $this->news;
        }
        return null;
    }

    // Get all news
    public function getAll()
    {
        return $this->news->readAll();
    }
}
