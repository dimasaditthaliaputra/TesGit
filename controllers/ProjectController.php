<?php
/**
 * FILE: controllers/ProjectController.php
 * FUNGSI: Controller untuk menangani operasi CRUD project/portfolio
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Project.php'; // Pastikan file Model ini dibuat juga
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
            // Sanitize Input sesuai kolom database
            $this->project->project_title = sanitize($_POST['project_title']);
            $this->project->category = sanitize($_POST['category']);
            $this->project->short_description = sanitize($_POST['short_description']);
            $this->project->start_date = sanitize($_POST['start_date']);
            
            // Logika is_present (Checkbox)
            $this->project->is_present = isset($_POST['is_present']) ? 1 : 0;
            
            // Logika End Date
            if ($this->project->is_present == 1) {
                $this->project->end_date = NULL;
            } else {
                $this->project->end_date = !empty($_POST['end_date']) ? sanitize($_POST['end_date']) : NULL;
            }

            // Handle file upload (Opsional: Jika tabel project punya kolom gambar_project)
            if (isset($_FILES['gambar_project']) && $_FILES['gambar_project']['error'] === 0) {
                $upload = uploadFile($_FILES['gambar_project'], 'project', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->project->gambar_project = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/project/index.php');
                    return;
                }
            } else {
                $this->project->gambar_project = ''; 
            }

            if ($this->project->create()) {
                setFlashMessage('success', 'Data project berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data project!');
            }

            redirect('admin/pages/project/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->project->id = $id;
            
            // Get old data
            if (!$this->project->readOne()) {
                setFlashMessage('danger', 'Data project tidak ditemukan!');
                redirect('admin/pages/project/index.php');
                return;
            }

            // Simpan nama foto lama (jika ada fitur upload gambar)
            $old_foto = isset($this->project->gambar_project) ? $this->project->gambar_project : '';

            $this->project->project_title = sanitize($_POST['project_title']);
            $this->project->category = sanitize($_POST['category']);
            $this->project->short_description = sanitize($_POST['short_description']);
            $this->project->start_date = sanitize($_POST['start_date']);
            
            $this->project->is_present = isset($_POST['is_present']) ? 1 : 0;
            
            if ($this->project->is_present == 1) {
                $this->project->end_date = NULL;
            } else {
                $this->project->end_date = !empty($_POST['end_date']) ? sanitize($_POST['end_date']) : NULL;
            }

            // Handle file upload
            if (isset($_FILES['gambar_project']) && $_FILES['gambar_project']['error'] === 0) {
                $upload = uploadFile($_FILES['gambar_project'], 'project', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'project');
                    }
                    $this->project->gambar_project = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/project/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->project->gambar_project = $old_foto;
            }

            if ($this->project->update()) {
                setFlashMessage('success', 'Data project berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data project!');
            }

            redirect('admin/pages/project/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->project->id = $id;
        
        if ($this->project->readOne()) {
            $foto = isset($this->project->gambar_project) ? $this->project->gambar_project : '';
            
            if ($this->project->delete()) {
                if ($foto) {
                    deleteFile($foto, 'project');
                }
                setFlashMessage('success', 'Data project berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data project!');
            }
        } else {
            setFlashMessage('danger', 'Data project tidak ditemukan!');
        }

        redirect('admin/pages/project/index.php');
    }

    // Get all projects
    public function getAll() {
        return $this->project->readAll();
    }

    // Get project by ID
    public function getById($id) {
        $this->project->id = $id;
        if ($this->project->readOne()) {
            return [
                'id' => $this->project->id,
                'project_title' => $this->project->project_title,
                'category' => $this->project->category,
                'short_description' => $this->project->short_description,
                'start_date' => $this->project->start_date,
                'end_date' => $this->project->end_date,
                'is_present' => $this->project->is_present,
                'gambar_project' => isset($this->project->gambar_project) ? $this->project->gambar_project : ''
            ];
        }
        return null;
    }

    // Get paginated projects
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->project->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $projectList = $this->project->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $projectList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>