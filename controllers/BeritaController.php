<?php
/**
 * FILE: controllers/BeritaController.php
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Berita.php';
require_once __DIR__ . '/../helpers/functions.php';

class BeritaController {
    private $db;
    private $berita;

    public function __construct() {
        // 1. Pastikan Session Dimulai agar bisa ambil ID User
        if (!isset($_SESSION['is_loggedin']) || $_SESSION['is_loggedin'] !== true) {
        setFlashMessage('danger', 'Silakan login terlebih dahulu.');
        header('Location: ' . ADMIN_URL . 'login.php');
        exit;
    }

    // 2. CEK ROLE: Hanya 'admin' yang boleh akses Controller ini
        if ($_SESSION['role'] !== 'admin') {
        // Jika lab_member mencoba masuk halaman admin
        setFlashMessage('danger', 'Anda tidak memiliki akses ke halaman Admin.');
        header('Location: ' . BASE_URL . 'index.php'); // Tendang ke halaman depan
        exit;
    }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->berita = new Berita($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // 2. Cek apakah user sudah login
            if (!isset($_SESSION['id'])) {
                setFlashMessage('danger', 'Sesi anda habis. Silakan login ulang.');
                header("Location: " . ADMIN_URL . "pages/auth/login.php");
                return;
            }

            $this->berita->title = sanitize($_POST['title']);
            
            // 3. PENTING: Ambil Content APA ADANYA (Raw HTML untuk Summernote)
            // JANGAN dipakaikan sanitize() atau strip_tags() disini
            $this->berita->content = $_POST['content']; 
            
            // 4. PENTING: Tanggal dibuat otomatis
            $this->berita->publish_date = date('Y-m-d H:i:s');
            $this->berita->is_publish = isset($_POST['is_publish']) ? 1 : 0;
            
            // 4. Ambil ID Penulis dari SESSION (Bukan dari Form POST)
            $this->berita->created_by = $_SESSION['id'];
            
            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'berita', ['jpg', 'jpeg', 'png']);
                if ($upload['success']) {
                    $this->berita->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    header("Location: " . ADMIN_URL . "pages/berita/create.php");
                    return;
                }
            } else {
                $this->berita->image_name = '';
            }

            if ($this->berita->create()) {
                setFlashMessage('success', 'Berita berhasil ditambahkan!');
                header("Location: " . ADMIN_URL . "pages/news/index.php");
            } else {
                setFlashMessage('danger', 'Gagal menyimpan ke database! Cek Model.');
                header("Location: " . ADMIN_URL . "pages/news/create.php");
            }
            exit;
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->berita->id = $id;
            if (!isset($_SESSION['id'])) {
                header("Location: " . ADMIN_URL . "pages/auth/login.php");
                return;
            }
            
            if (!$this->berita->readOne()) {
                setFlashMessage('danger', 'Data berita tidak ditemukan!');
                header("Location: " . ADMIN_URL . "pages/news/index.php");
                return;
            }

            $old_foto = $this->berita->image_name;

            $this->berita->title = sanitize($_POST['title']);
            
            // 5. PENTING: Content Update juga jangan disanitize
            $this->berita->content = $_POST['content'];
            
            $this->berita->publish_date = date('Y-m-d H:i:s');
            $this->berita->is_publish = isset($_POST['is_publish']) ? 1 : 0;

            $this->berita->created_by = $_SESSION['id'];
            
            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'berita', ['jpg', 'jpeg', 'png']);
                if ($upload['success']) {
                    if ($old_foto) deleteFile($old_foto, 'berita');
                    $this->berita->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    header("Location: " . ADMIN_URL . "pages/news/edit.php?id=" . $id);
                    return;
                }
            } else {
                $this->berita->image_name = $old_foto;
            }

            if ($this->berita->update()) {
                setFlashMessage('success', 'Berita berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate berita!');
            }

            header("Location: " . ADMIN_URL . "pages/news/index.php");
            exit;
        }
    }

    // ... (Fungsi delete, getAll, dll biarkan sama seperti file lama) ...
    public function delete($id) {
        $this->berita->id = $id;
        if ($this->berita->readOne()) {
            $foto = $this->berita->image_name;
            if ($this->berita->delete()) {
                if ($foto) deleteFile($foto, 'berita');
                setFlashMessage('success', 'Berita berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus berita!');
            }
        }
        header("Location: " . ADMIN_URL . "pages/news/index.php");
    }

    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->berita->countAll();
        $pagination = paginate($total, $limit, $page);
        $beritaList = $this->berita->readPaginated($limit, $pagination['offset']);
        return ['data' => $beritaList, 'pagination' => $pagination, 'total' => $total];
    }

    public function getById($id) {
        $this->berita->id = $id;
        if ($this->berita->readOne()) {
            // Return sebagai OBJECT (bukan array) agar sesuai dengan view edit.php Anda
            return $this->berita;
        }
        return null;
    }
}
?>