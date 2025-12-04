<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Roles.php';
require_once __DIR__ . '/../helpers/functions.php';

class RolesController {
    private $db;
    private $roleModel;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->roleModel = new Roles($this->db);
    }

    /* ========================================================
     * ROLE FUNCTIONS
     * ======================================================*/

    // Ambil semua role
    public function getAllowedRoles() {
        return $this->roleModel->getAllowedRoles();
    }

    // Ambil role berdasarkan ID
    public function getRoleById($id) {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Simpan role baru
    public function createRole() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $role_name = sanitize($_POST['role_name']);

        $stmt = $this->db->prepare("INSERT INTO roles (role_name) VALUES (?)");

        $stmt->execute([$role_name])
            ? setFlashMessage('success', 'Role berhasil ditambahkan!')
            : setFlashMessage('danger', 'Gagal menambahkan role.');

        redirect('admin/pages/roles/index.php');
    }

    // Update role
    public function updateRole($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $role_name = sanitize($_POST['role_name']);

        $stmt = $this->db->prepare("UPDATE roles SET role_name = ? WHERE id = ?");

        $stmt->execute([$role_name, $id])
            ? setFlashMessage('success', 'Role berhasil diupdate!')
            : setFlashMessage('danger', 'Gagal update role!');

        redirect('admin/pages/roles/index.php');
    }

    /* ========================================================
     * USER FUNCTIONS
     * ======================================================*/

    public function getUserById($id) {
        $stmt = $this->db->prepare(
            "SELECT u.id_users, u.username, u.role_id, r.role_name 
             FROM users u 
             LEFT JOIN roles r ON u.role_id = r.id 
             WHERE u.id_users = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tambah user
    public function storeUser() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $username = sanitize($_POST['username']);
        $role_id  = sanitize($_POST['role_id']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        if (!$this->roleModel->validateRole($role_id)) {
            setFlashMessage('danger', 'Role tidak valid!');
            redirect('admin/pages/users/index.php');
            exit;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO users (username, password, role_id) VALUES (?, ?, ?)"
        );

        $stmt->execute([$username, $password, $role_id])
            ? setFlashMessage('success', 'User berhasil ditambahkan!')
            : setFlashMessage('danger', 'Gagal menambah user!');

        redirect('admin/pages/users/index.php');
    }

    // Update user
    public function updateUser($id) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $username = sanitize($_POST['username']);
        $role_id  = sanitize($_POST['role_id']);

        if (!$this->roleModel->validateRole($role_id)) {
            setFlashMessage('danger', 'Role tidak valid!');
            redirect('admin/pages/users/index.php');
            exit;
        }

        if (!empty($_POST['password'])) {
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $query = "UPDATE users SET username=?, password=?, role_id=? WHERE id_users=?";
            $params = [$username, $password, $role_id, $id];
        } else {
            $query = "UPDATE users SET username=?, role_id=? WHERE id_users=?";
            $params = [$username, $role_id, $id];
        }

        $stmt = $this->db->prepare($query);

        $stmt->execute($params)
            ? setFlashMessage('success', 'User berhasil diupdate!')
            : setFlashMessage('danger', 'Gagal update user!');

        redirect('admin/pages/users/index.php');
    }

    // Hapus user
    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id_users=?");

        $stmt->execute([$id])
            ? setFlashMessage('success', 'User berhasil dihapus!')
            : setFlashMessage('danger', 'Gagal menghapus user!');

        redirect('admin/pages/users/index.php');
    }
    // Hapus role
    public function delete($id){
        $query = "DELETE FROM roles WHERE id = :id";  // ✔ BENAR
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id", $id);

    return $stmt->execute();
    }


}
