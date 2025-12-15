<?php
/**
 * FILE: controllers/PublishArticlesController.php
 * FUNCTION: Controller to handle publish_articles CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/PublishArticles.php'; // Make sure the model file already exists
require_once __DIR__ . '/../helpers/functions.php';

class PublishArticlesController {
    private $db;
    private $publishArticles;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->publishArticles = new PublishArticles($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Get input from form and sanitize
            $this->publishArticles->project_id = sanitize($_POST['project_id']);
            $this->publishArticles->title      = sanitize($_POST['title']);
            $this->publishArticles->year       = sanitize($_POST['year']);

            if ($this->publishArticles->create()) {
                setFlashMessage('success', 'Article successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add article data!');
            }

            // Redirect back to the publish_articles index page
            redirect('admin/pages/publisharticles/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->publishArticles->id = $id;

            // Check if old data exists
            if (!$this->publishArticles->readOne()) {
                setFlashMessage('danger', 'Article data not found!');
                redirect('admin/pages/publisharticles/index.php');
                return;
            }

            // Update property with new data
            $this->publishArticles->project_id = sanitize($_POST['project_id']);
            $this->publishArticles->title      = sanitize($_POST['title']);
            $this->publishArticles->year       = sanitize($_POST['year']);

            if ($this->publishArticles->update()) {
                setFlashMessage('success', 'Article successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update article data!');
            }

            redirect('admin/pages/publisharticles/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->publishArticles->id = $id;
        
        if ($this->publishArticles->delete()) {
            setFlashMessage('success', 'Article successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete article data!');
        }

        redirect('admin/pages/publisharticles/index.php');
    }

    // Get all articles (usually for DataTables / getAll.php)
    public function getAll() {
        return $this->publishArticles->getAll();
    }

    // Get article by ID (usually for Edit form)
    public function getById($id) {
        $this->publishArticles->id = $id;
        
        if ($this->publishArticles->readOne()) {
            return [
                'id'            => $this->publishArticles->id,
                'project_id'    => $this->publishArticles->project_id,
                'title'         => $this->publishArticles->title,
                'year'          => $this->publishArticles->year
            ];
        }
        return null;
    }
}
?>