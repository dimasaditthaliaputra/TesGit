<?php
/**
 * FILE: app/controllers/AuthController.php
 * FUNGSI: Menangani Login dengan Role
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/User.php'; 
require_once __DIR__ . '/../helpers/functions.php';

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new User($this->db);
    }

    public function login() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'];
            $password = $_POST['password'];

            // Cek username
            if ($this->user->getByUsername($username)) {

                // Cek password
                if ($password === $this->user->password) {

                    // Set session yang benar & konsisten
                    $_SESSION['users_loggedin'] = true;
                    $_SESSION['id']        = $this->user->id_users;
                    $_SESSION['username']       = $this->user->username;
                    $_SESSION['role_id']        = $this->user->role_id;
                    $_SESSION['role_name']      = $this->user->role_name;

                    setFlashMessage('success', 'Login berhasil!');

                    // Arahkan
                    $this->redirectBasedOnRole($this->user->role_name);

                } else {
                    setFlashMessage('danger', 'Password salah!');
                }

            } else {
                setFlashMessage('danger', 'Username tidak ditemukan!');
            }
        }
    }

    private function redirectBasedOnRole($role_name) {

        if ($role_name === 'admin') {
            header("Location: " . ADMIN_URL . "pages/dashboard/dashboard.php");
            exit;
        }

        if ($role_name === 'lab_member') {
            header("Location: " . MEMBER_URL . "pages/dashboard/dashboard.php");
            exit;
        }

        // Fallback
        header("Location: " . BASE_URL . "index.php");
        exit;
    }

    public function logout() {
        session_destroy();
        header("Location: " . ADMIN_URL . "pages/auth/login.php");
        exit;
    }
}
?>