<?php
/**
 * FILE: controllers/RoleController.php
 * FUNCTION: Controller to handle role CRUD operations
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
                setFlashMessage('success', 'Role data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add role data!');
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
                setFlashMessage('danger', 'Role data not found!');
                redirect('admin/pages/roles/index.php');
                return;
            }

            $this->roles->role_name = sanitize($_POST['role_name']);

            if ($this->roles->update()) {
                setFlashMessage('success', 'Role data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update role data!');
            }

            redirect('admin/pages/roles/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->roles->id = $id;
        if ($this->roles->delete()) {
            setFlashMessage('success', 'Role data successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete role data!');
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