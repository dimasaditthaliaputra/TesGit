<?php
/**
 * FILE: controllers/PartnerController.php
 * FUNGSI: Controller untuk menangani operasi CRUD partner
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Partner.php';
require_once __DIR__ . '/../helpers/functions.php';

class PartnerController {
    private $db;
    private $partner;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->partner = new Partner($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->partner->partner_name = sanitize($_POST['partner_name']);
            $this->partner->url = sanitize($_POST['url']);

            // Handle file upload
            if (isset($_FILES['partner_logo']) && $_FILES['partner_logo']['error'] === 0) {
                $upload = uploadFile($_FILES['partner_logo'], 'partner', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->partner->partner_logo = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/partner/index.php');
                    return;
                }
            } else {
                $this->partner->partner_logo = '';
            }

            if ($this->partner->create()) {
                setFlashMessage('success', 'Data partner berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data partner!');
            }

            redirect('admin/pages/partner/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->partner->id = $id;
            
            // Get old data
            if (!$this->partner->readOne()) {
                setFlashMessage('danger', 'Data partner tidak ditemukan!');
                redirect('admin/pages/partner/index.php');
                return;
            }

            $old_foto = $this->partner->partner_logo;

            $this->partner->partner_name = sanitize($_POST['partner_name']);
            $this->partner->url = sanitize($_POST['url']);

            // Handle file upload
            if (isset($_FILES['partner_logo']) && $_FILES['partner_logo']['error'] === 0) {
                $upload = uploadFile($_FILES['partner_logo'], 'partner', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'partner');
                    }
                    $this->partner->partner_logo = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/partner/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->partner->partner_logo = $old_foto;
            }

            if ($this->partner->update()) {
                setFlashMessage('success', 'Data partner berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data partner!');
            }

            redirect('admin/pages/partner/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->partner->id = $id;
        
        // Get data first to delete file
        if ($this->partner->readOne()) {
            $foto = $this->partner->partner_logo;
            
            if ($this->partner->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'partner');
                }
                setFlashMessage('success', 'Data partner berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data partner!');
            }
        } else {
            setFlashMessage('danger', 'Data partner tidak ditemukan!');
        }

        redirect('admin/pages/partner/index.php');
    }

    // Get all partner
    public function getAll() {
        return $this->partner->readAll();
    }

    // Get partner by ID
    public function getById($id) {
        $this->partner->id = $id;
        if ($this->partner->readOne()) {
            return [
                'id' => $this->partner->id,
                'partner_name' => $this->partner->partner_name,
                'partner_logo' => $this->partner->partner_logo,
                'url' => $this->partner->url
            ];
        }
        return null;
    }

    // Get paginated partner
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->partner->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $partnerList = $this->partner->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $partnerList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>