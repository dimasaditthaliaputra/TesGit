<?php
/**
 * FILE: controllers/ProductsController.php
 * FUNCTION: Controller to handle product CRUD operations (Translated to English)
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
            // FIX: The field 'image_name' is not present in $_POST; it comes from $_FILES. 
            // Setting it here without checking $_FILES is safer, assuming empty string means no upload.
            // The image_name property will be overwritten later if a file is uploaded.
            $this->products->image_name = ''; 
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
            }

            if ($this->products->create()) {
                setFlashMessage('success', 'Product data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add product data!');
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
                setFlashMessage('danger', 'Product data not found!');
                redirect('admin/pages/products/index.php');
                return;
            }

            $old_image_name = $this->products->image_name;
            
            // FIX: Do NOT set $this->products->image_name = sanitize($_POST['image_name']) here. 
            // $_POST['image_name'] is always empty for a file input. Setting it here would delete the old value.
            
            $this->products->product_name = sanitize($_POST['product_name']);
            $this->products->description = sanitize($_POST['description']);
            $this->products->release_date = sanitize($_POST['release_date']);
            $this->products->product_link = sanitize($_POST['product_link']);
            // NOTE: We keep $this->products->image_name as $old_image_name for now.

            // Handle file upload
            if (isset($_FILES['image_name']) && $_FILES['image_name']['error'] === 0) {
                $upload = uploadFile($_FILES['image_name'], 'products', ['jpg', 'jpeg', 'png']);
                
                if ($upload['success']) {
                    // Delete old file
                    if ($old_image_name) {
                        deleteFile($old_image_name, 'products');
                    }
                    $this->products->image_name = $upload['filename'];
                } else {
                    setFlashMessage('danger', $upload['message']);
                    redirect('admin/pages/products/index.php');
                    return;
                }
            } else {
                // Keep old image name if no new file was uploaded
                $this->products->image_name = $old_image_name;
            }

            if ($this->products->update()) {
                setFlashMessage('success', 'Product data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update product data!');
            }

            redirect('admin/pages/products/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->products->id = $id;
        
        // Get data first to delete file
        if ($this->products->readOne()) {
            $image_name = $this->products->image_name;
            
            if ($this->products->delete()) {
                // Delete file
                if ($image_name) {
                    deleteFile($image_name, 'products');
                }
                setFlashMessage('success', 'Product data successfully deleted!');
            } else {
                setFlashMessage('danger', 'Failed to delete product data!');
            }
        } else {
            setFlashMessage('danger', 'Product data not found!');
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
}