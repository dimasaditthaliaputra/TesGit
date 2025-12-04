<?php
/**
 * FILE: controllers/RolesController.php
 * FUNCTION: Controller to handle product CRUD operations (Translated to English)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Roles.php';
require_once __DIR__ . '/../helpers/functions.php';

class RoleController {
    private $db;
    private $roles;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->roles = new Roles($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->roles->role_name = sanitize($_POST['role_name']);

            if ($this->roles->create()) {
                setFlashMessage('success', 'Roles data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add product data!');
            }

            redirect('admin/pages/roles/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->roles->id = $id;
            
            // Get old data
            if (!$this->roles->readOne()) {
                setFlashMessage('danger', 'Roles data not found!');
                redirect('admin/pages/roles/index.php');
                return;
            }

            $this->roles->role_name = sanitize($_POST['role_name']);

            if ($this->roles->update()) {
                setFlashMessage('success', 'Roles data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update product data!');
            }

            redirect('admin/pages/roles/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->roles->id = $id;
        if ($this->roles->delete()) {
            setFlashMessage('success', 'Roles data successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete product data!');
        }

        redirect('admin/pages/roles/index.php');
    }

    // Get all roles
    public function getAll() {
        return $this->roles->readAll();
    }

    // Get roles by ID
    public function getById($id) {
        $this->roles->id = $id;
        if ($this->roles->readOne()) {
            return [
                'id' => $this->roles->id,
                'role_name' => $this->roles->role_name
            ];
        }
        return null;
    }
}