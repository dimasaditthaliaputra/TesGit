<?php
/**
 * FILE: controllers/ProjectController.php
 * FUNCTION: Controller Project (Cleaned - No Image Logic)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../helpers/functions.php';

class ProjectController {
    private $db;
    private $project;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->project = new Project($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Sanitize & Populate Model Properties
            $this->project->project_title     = sanitize($_POST['project_title']);
            $this->project->category          = sanitize($_POST['category']);
            $this->project->short_description = sanitize($_POST['short_description']);
            $this->project->start_date        = sanitize($_POST['start_date']);
            
            // Logic Checkbox 'is_present'
            $this->project->is_present = isset($_POST['is_present']) ? 1 : 0;
            
            // Logic End Date
            if ($this->project->is_present == 1) {
                $this->project->end_date = NULL;
            } else {
                $this->project->end_date = !empty($_POST['end_date']) ? sanitize($_POST['end_date']) : NULL;
            }

            // [REMOVED] Image Upload Logic

            // 2. Panggil Model Create
            if ($this->project->create()) {
                setFlashMessage('success', 'Project successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add project data!');
            }

            redirect('admin/pages/project/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->project->id = $id;
            
            // Check existence
            if (!$this->project->readOne()) {
                setFlashMessage('danger', 'Project data not found!');
                redirect('admin/pages/project/index.php');
                return;
            }

            // Update properties
            $this->project->project_title     = sanitize($_POST['project_title']);
            $this->project->category          = sanitize($_POST['category']);
            $this->project->short_description = sanitize($_POST['short_description']);
            $this->project->start_date        = sanitize($_POST['start_date']);
            $this->project->is_present        = isset($_POST['is_present']) ? 1 : 0;
            $this->project->end_date          = ($this->project->is_present == 1) ? NULL : (!empty($_POST['end_date']) ? sanitize($_POST['end_date']) : NULL);


            // Panggil Model Update
            if ($this->project->update()) {
                setFlashMessage('success', 'Project successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update project data!');
            }

            redirect('admin/pages/project/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->project->id = $id;
        
        // Panggil Model Delete directly
        if ($this->project->delete()) {
            setFlashMessage('success', 'Project successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete project data!');
        }

        redirect('admin/pages/project/index.php');
    }

    // Get all projects (untuk DataTables)
    public function getAll() {
        $stmt = $this->project->readAll(); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get project by ID (untuk Form Edit)
    public function getById($id) {
        $this->project->id = $id;
        
        if ($this->project->readOne()) {
            return [
                'id'                => $this->project->id,
                'project_title'     => $this->project->project_title,
                'category'          => $this->project->category,
                'short_description' => $this->project->short_description,
                'start_date'        => $this->project->start_date,
                'end_date'          => $this->project->end_date,
                'is_present'        => $this->project->is_present
            ];
        }
        return null;
    }
}
?>