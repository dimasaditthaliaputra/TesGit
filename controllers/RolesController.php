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
            "SELECT u.id_users, u.username, u.id_roles, r.role_name 
             FROM users u 
             LEFT JOIN roles r ON u.id_roles = r.id 
             WHERE u.id_users = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    // Hapus role
    public function delete($id){
        $query = "DELETE FROM roles WHERE id = :id";  // ✔ BENAR
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":id", $id);

    return $stmt->execute();
    }


}
