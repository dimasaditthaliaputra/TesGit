<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Project.php'; 
require_once __DIR__ . '/../helpers/functions.php'; // Asumsi berisi sanitize, setFlashMessage, redirect, uploadFile, deleteFile

class ProjectController {
    private $db;
    private $project;

    public function __construct() {
        // Inisialisasi koneksi database dan Model
        $database = new Database();
        $this->db = $database->getConnection();
        $this->project = new Project($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 1. Sanitize & Populate Model Properties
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

            // 2. Handle File Upload
            $this->project->gambar_project = '';
            if (isset($_FILES['gambar_project']) && $_FILES['gambar_project']['error'] === 0) {
                // Asumsi fungsi uploadFile sudah ada dan berfungsi
                $upload = uploadFile($_FILES['gambar_project'], 'project', ['jpg', 'jpeg', 'png']); 
                if ($upload['success']) {
                    $this->project->gambar_project = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/project/create.php'); // Redirect ke form create jika gagal upload
                    return;
                }
            }

            // 3. Panggil Model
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
            
            // Ambil data lama untuk referensi foto lama
            if (!$this->project->readOne()) {
                setFlashMessage('danger', 'Data project tidak ditemukan!');
                redirect('admin/pages/project/index.php');
                return;
            }
            $old_foto = $this->project->gambar_project;

            // Update properties
            $this->project->project_title = sanitize($_POST['project_title']);
            $this->project->category = sanitize($_POST['category']);
            $this->project->short_description = sanitize($_POST['short_description']);
            $this->project->start_date = sanitize($_POST['start_date']);
            $this->project->is_present = isset($_POST['is_present']) ? 1 : 0;
            $this->project->end_date = ($this->project->is_present == 1) ? NULL : (!empty($_POST['end_date']) ? sanitize($_POST['end_date']) : NULL);

            // Handle file upload
            if (isset($_FILES['gambar_project']) && $_FILES['gambar_project']['error'] === 0) {
                $upload = uploadFile($_FILES['gambar_project'], 'project', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    if ($old_foto) { deleteFile($old_foto, 'project'); }
                    $this->project->gambar_project = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/project/edit.php?id=' . $id);
                    return;
                }
            } else {
                $this->project->gambar_project = $old_foto; // Pertahankan foto lama
            }

            // Panggil Model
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
        
        // Ambil data untuk hapus file
        if ($this->project->readOne()) {
            $foto = $this->project->gambar_project;
            
            if ($this->project->delete()) {
                if ($foto) { deleteFile($foto, 'project'); } 
                setFlashMessage('success', 'Data project berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data project!');
            }
        } else {
            setFlashMessage('danger', 'Data project tidak ditemukan!');
        }

        redirect('admin/pages/project/index.php');
    }

    // Get all projects (untuk DataTables Endpoint)
    public function getAll() {
        $stmt = $this->project->readAll(); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get project by ID (untuk form Edit)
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
                'gambar_project' => $this->project->gambar_project
            ];
        }
        return null;
    }
}
?>