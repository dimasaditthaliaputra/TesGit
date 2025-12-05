<?php
/**
 * FILE: controllers/UsersController.php
 * FUNCTION: Controller to handle product CRUD operations (Translated to English)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../helpers/functions.php';

class UsersController {
    private $db;
    private $users;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->users = new Users($this->db);
    }

    // Handle Create
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->users->username = sanitize($_POST['username']);
            $this->users->password = sanitize($_POST['password']);
            $this->users->email = sanitize($_POST['email']);
            $this->users->id_roles = sanitize($_POST['id_roles']);

            if ($this->users->create()) {
                setFlashMessage('success', 'Users data successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add product data!');
            }

            redirect('admin/pages/users/index.php');
        }
    }

    // Handle Update
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->users->id = $id;

            // Get old data
            if (!$this->users->readOne()) {
                setFlashMessage('danger', 'Users data not found!');
                redirect('admin/pages/users/index.php');
                return;
            }

            $this->users->username = sanitize($_POST['username']);
            $this->users->password = sanitize($_POST['password']);
            $this->users->email = sanitize($_POST['email']);
            $this->users->id_roles = sanitize($_POST['id_roles']);

            if ($this->users->update()) {
                setFlashMessage('success', 'Users data successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update product data!');
            }

            redirect('admin/pages/users/index.php');
        }
    }

    // Handle Delete
    public function delete($id) {
        $this->users->id = $id;
        if ($this->users->delete()) {
            setFlashMessage('success', 'Users data successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete product data!');
        }

        redirect('admin/pages/users/index.php');
    }

    // Get all users
    public function getAll() {
        return $this->users->readAll();
    }

    // Get users by ID
    public function getById($id) {
        $this->users->id = $id;
        if ($this->users->readOne()) {
            return [
                'id' => $this->users->id,
                'username' => $this->users->username,
                'password' => $this->users->password,
                'email' => $this->users->email,
                'id_roles' => $this->users->id_roles
            ];
        }
        return null;
    }
}