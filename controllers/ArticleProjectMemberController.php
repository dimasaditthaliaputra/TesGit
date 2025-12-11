<?php
/**
 * FILE: controllers/ArticleProjectMemberController.php
 * PURPOSE: Controller for Article Project Member CRUD operations
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/ArticleProjectMember.php';
require_once __DIR__ . '/../helpers/functions.php';

class ArticleProjectMemberController {
    private $db;
    private $model;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->model = new ArticleProjectMember($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->project_id    = sanitize($_POST['project_id']);
            $this->model->lab_member_id = sanitize($_POST['lab_member_id']);
            $this->model->title         = sanitize($_POST['title']);
            $this->model->year          = sanitize($_POST['year']);

            // Basic Validation
            if (empty($this->model->project_id) || empty($this->model->lab_member_id) || empty($this->model->title)) {
                setFlashMessage('danger', 'Project, Member, and Title are required!');
                redirect('admin/pages/article_member/create.php');
                return;
            }

            if ($this->model->create()) {
                setFlashMessage('success', 'Article Member data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add Article Member data!');
            }

            redirect('admin/pages/article_member/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->id = (int)$id; 
            
            if (!$this->model->readOne()) {
                setFlashMessage('danger', 'Article Member data not found!');
                redirect('admin/pages/article_member/index.php');
                return;
            }

            $this->model->project_id    = sanitize($_POST['project_id']);
            $this->model->lab_member_id = sanitize($_POST['lab_member_id']);
            $this->model->title         = sanitize($_POST['title']);
            $this->model->year          = sanitize($_POST['year']);

            // Basic Validation
            if (empty($this->model->project_id) || empty($this->model->lab_member_id) || empty($this->model->title)) {
                setFlashMessage('danger', 'Project, Member, and Title are required!');
                redirect('admin/pages/article_member/edit.php?id=' . $id);
                return;
            }

            if ($this->model->update()) {
                setFlashMessage('success', 'Article Member data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update Article Member data!');
            }

            redirect('admin/pages/article_member/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->model->id = (int)$id; 
        
        if ($this->model->delete()) {
            setFlashMessage('success', 'Article Member data successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete Article Member data!');
        }

        redirect('admin/pages/article_member/index.php');
    }

    // Get all data (for DataTables)
    public function getAll() {
        $stmt = $this->model->readAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get data by ID (for Edit Form)
    public function getById($id) {
        $this->model->id = (int)$id;
        if ($this->model->readOne()) {
            return [
                'id'            => $this->model->id,
                'project_id'    => $this->model->project_id,
                'lab_member_id' => $this->model->lab_member_id,
                'title'         => $this->model->title,
                'year'          => $this->model->year
            ];
        }
        return null;
    }

    // Helper: Get all Projects (for dropdown)
    public function getAllProjects() {
        return $this->model->getAllProjects();
    }

    // Helper: Get all Members (for dropdown)
    public function getAllMembers() {
        return $this->model->getAllMembers();
    }
}
?>