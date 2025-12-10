<?php
/**
 * FILE: controllers/UsersController.php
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

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->users->username = sanitize($_POST['username']);
            $this->users->password = sanitize($_POST['password']);
            $this->users->email = sanitize($_POST['email']);
            $this->users->id_roles = sanitize($_POST['id_roles']);
            
            // [NEW] Handle id_member. Allow null/empty if not selected.
            $id_member = isset($_POST['id_member']) ? sanitize($_POST['id_member']) : null;
            $this->users->id_member = ($id_member === "") ? null : $id_member;

            if ($this->users->create()) {
                setFlashMessage('success', 'User successfully added!');
            } else {
                setFlashMessage('danger', 'Failed to add user!');
            }

            redirect('admin/pages/users/index.php');
        }
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->users->id = $id;

            // Get old data check
            if (!$this->users->getById($id)) {
                setFlashMessage('danger', 'User not found!');
                redirect('admin/pages/users/index.php');
                return;
            }

            $this->users->username = sanitize($_POST['username']);
            $this->users->password = sanitize($_POST['password']);
            $this->users->email = sanitize($_POST['email']);
            $this->users->id_roles = sanitize($_POST['id_roles']);
            
            // [NEW] Handle id_member update
            $id_member = isset($_POST['id_member']) ? sanitize($_POST['id_member']) : null;
            $this->users->id_member = ($id_member === "") ? null : $id_member;

            if ($this->users->update()) {
                setFlashMessage('success', 'User successfully updated!');
            } else {
                setFlashMessage('danger', 'Failed to update user!');
            }

            redirect('admin/pages/users/index.php');
        }
    }

    public function delete($id) {
        $this->users->id = $id;
        if ($this->users->delete()) {
            setFlashMessage('success', 'User successfully deleted!');
        } else {
            setFlashMessage('danger', 'Failed to delete user!');
        }
        redirect('admin/pages/users/index.php');
    }

    public function getAll() {
        return $this->users->readAll();
    }

    public function getById($id) {
        if ($this->users->getById($id)) {
            return [
                'id' => $this->users->id,
                'username' => $this->users->username,
                'password' => $this->users->password,
                'email' => $this->users->email,
                'id_roles' => $this->users->id_roles,
                'id_member' => $this->users->id_member // [NEW] Return id_member
            ];
        }
        return null;
    }
}
?>