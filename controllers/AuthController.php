<?php

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../models/Users.php';
require_once __DIR__ . '/../helpers/functions.php';

class AuthController
{
    private $db;
    private $user;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->user = new Users($this->db);
    }

    private function createSession($user_data)
    {
        session_regenerate_id(true);

        $_SESSION['is_loggedin'] = true;
        $_SESSION['id']          = $user_data->id;
        $_SESSION['username']    = $user_data->username;
        $_SESSION['role_id']     = $user_data->id_roles;
        $_SESSION['member_id']   = $user_data->id_member;
        $_SESSION['role']        = $user_data->role_name;
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'];
            $password = $_POST['password'];

            if ($this->user->getByUsername($username)) {
                if ($password === $this->user->password) {

                    $this->createSession($this->user);
                    

                    $this->handleRememberMe($this->user->id, $this->user->role_name);

                    setFlashMessage('authSuccess', 'Sign In success!');

                    $this->redirectBasedOnRole($this->user->role_name);
                } else {
                    setFlashMessage('danger', 'Incorrect Username or Password');
                    $this->forgetRememberMe();
                }
            } else {
                setFlashMessage('danger', 'Username tidak ditemukan!');
                $this->forgetRememberMe();
            }
        }
    }

    private function redirectBasedOnRole($role_name)
    {
        if ($role_name === 'admin') {
            header("Location: " . ADMIN_URL . "pages/dashboard/dashboard.php");
            exit;
        }

        if ($role_name === 'lab_member') {
            header("Location: " . MEMBER_URL . "pages/dashboard/dashboard.php");
            exit;
        }

        header("Location: " . BASE_URL . "index.php");
        exit;
    }

    private function handleRememberMe($user_id, $role_name)
    {
        if (isset($_POST['remember_me']) && $_POST['remember_me'] === '1') {

            $cookie_data = $user_id . '|' . $role_name;

            unset($_SESSION['remember_token']);

            $expiry = time() + (86400 * 7);

            setcookie(
                'inlet_remember_me',
                $cookie_data,
                [
                    'expires' => $expiry,
                    'path' => '/',
                    'httponly' => true,
                    'secure' => IS_HTTPS,
                    'samesite' => 'Lax'
                ]
            );
        } else {
            $this->forgetRememberMe();
        }
    }

    private function forgetRememberMe()
    {
        if (isset($_COOKIE['inlet_remember_me'])) {
            setcookie('inlet_remember_me', '', time() - 3600, '/');
        }
        unset($_SESSION['remember_token']);
    }

    public function checkRememberMeCookie()
    {
        if (!isset($_SESSION['is_loggedin']) && isset($_COOKIE['inlet_remember_me'])) {

            $cookie_data = $_COOKIE['inlet_remember_me'];
            $parts = explode('|', $cookie_data);

            if (count($parts) === 2) {
                $user_id = $parts[0];
                $role_name = $parts[1];

                if ($this->user->getById($user_id)) {

                    if ($this->user->role_name === $role_name) {

                        $this->createSession($this->user);

                        $expiry = time() + (86400 * 30);
                        setcookie('inlet_remember_me', $cookie_data, [
                            'expires' => $expiry,
                            'path' => '/',
                            'httponly' => true,
                            'secure' => IS_HTTPS,
                            'samesite' => 'Lax'
                        ]);

                        return true;
                    }
                }
            }
            $this->forgetRememberMe();
            return false;
        }

        return false;
    }

    public function logout()
    {
        switch ($_SESSION['role']) {
            case 'admin':
                $this->forgetRememberMe();
                session_destroy();
                header("Location: " . ADMIN_URL . "pages/auth/login.php");
                exit;
            case 'lab_member':
                $this->forgetRememberMe();
                session_destroy();
                header("Location: " . MEMBER_URL . "pages/auth/login.php");
                exit;
            default:
                $this->forgetRememberMe();
                session_destroy();
                header("Location: " . BASE_URL . "index.php");
                exit;
        }
    }
}