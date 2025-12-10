<?php
/**
 * FILE: includes/config.php
 * FUNGSI: Konfigurasi database dan konstanta aplikasi
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_PORT', '5433');
define('DB_NAME', 'db_amanda'); // Sesuaikan dengan nama database Anda
define('DB_USER', 'postgres');
define('DB_PASS', '123456789'); // Ganti dengan password PostgreSQL Anda

// Base URL Configuration
define('BASE_URL', 'http://localhost/inlet_fixpunyaku/');
define('ADMIN_URL', BASE_URL . 'admin/');
define('MEMBER_URL', BASE_URL . 'member/');
define('PUBLIC_URL', BASE_URL . 'public/');

// Upload Directory
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . 'uploads/');

// Session Configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('IS_HTTPS', 
    (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
);

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Error Reporting (Development Mode)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>