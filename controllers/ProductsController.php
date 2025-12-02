<?php
/**
 * FILE: controllers/StaffController.php
 * FUNGSI: Controller untuk menangani operasi CRUD products
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Products.php';
require_once __DIR__ . '/../helpers/functions.php';

class ProductsController {
    private $db;
    private $products;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->products = new Products($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->products->product_name = sanitize($_POST['product_name']);
            $this->products->description = sanitize($_POST['description']);
            $this->products->image_name = sanitize($_POST['image_name']);
            $this->products->release_date = sanitize($_POST['release_date']);
            $this->products->product_link = sanitize($_POST['product_link']);

            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'products', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    $this->products->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/products/index.php');
                    return;
                }
            } else {
                $this->products->image_name = '';
            }

            if ($this->products->create()) {
                setFlashMessage('success', 'Data products berhasil ditambahkan!');
            } else {
                setFlashMessage('danger', 'Gagal menambahkan data products!');
            }

            redirect('admin/pages/products/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->products->id = $id;
            
            // Get old data
            if (!$this->products->readOne()) {
                setFlashMessage('danger', 'Data products tidak ditemukan!');
                redirect('admin/pages/products/index.php');
                return;
            }

            $old_foto = $this->products->image_name;

            $this->products->product_name = sanitize($_POST['product_name']);
            $this->products->description = sanitize($_POST['description']);
            $this->products->image_name = sanitize($_POST['image_name']);
            $this->products->release_date = sanitize($_POST['release_date']);
            $this->products->product_link = sanitize($_POST['product_link']);

            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'products', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_foto) {
                        deleteFile($old_foto, 'products');
                    }
                    $this->products->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/products/index.php');
                    return;
                }
            } else {
                // Keep old foto
                $this->products->image_name = $old_foto;
            }

            if ($this->products->update()) {
                setFlashMessage('success', 'Data products berhasil diupdate!');
            } else {
                setFlashMessage('danger', 'Gagal mengupdate data products!');
            }

            redirect('admin/pages/products/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->products->id = $id;
        
        // Get data first to delete file
        if ($this->products->readOne()) {
            $foto = $this->products->image_name;
            
            if ($this->products->delete()) {
                // Delete file
                if ($foto) {
                    deleteFile($foto, 'products');
                }
                setFlashMessage('success', 'Data products berhasil dihapus!');
            } else {
                setFlashMessage('danger', 'Gagal menghapus data products!');
            }
        } else {
            setFlashMessage('danger', 'Data products tidak ditemukan!');
        }

        redirect('admin/pages/products/index.php');
    }

    // Get all products
    public function getAll() {
        return $this->products->readAll();
    }

    // Get products by ID
    public function getById($id) {
        $this->products->id = $id;
        if ($this->products->readOne()) {
            return [
                'id' => $this->products->id,
                'product_name' => $this->products->product_name,
                'description' => $this->products->description,
                'image_name' => $this->products->image_name,
                'release_date' => $this->products->release_date,
                'product_link' => $this->products->product_link
            ];
        }
        return null;
    }

    // Get paginated products
    public function getPaginated($page = 1, $limit = 10) {
        $total = $this->products->countAll();
        $pagination = paginate($total, $limit, $page);
        
        $productList = $this->products->readPaginated($limit, $pagination['offset']);
        
        return [
            'data' => $productList,
            'pagination' => $pagination,
            'total' => $total
        ];
    }
}
?>