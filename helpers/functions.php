<?php

// Redirect helper
function redirect($url) {
    header("Location: " . base_url($url));
    exit;
}

/* =========================
    URL HELPERS
========================= */

function base_url($path = '') {
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

function admin_url($path = '') {
    return rtrim(ADMIN_URL, '/') . '/' . ltrim($path, '/');
}

function public_url($path = '') {
    return rtrim(PUBLIC_URL, '/') . '/' . ltrim($path, '/');
}

function upload_url($path = '') {
    return rtrim(UPLOAD_URL, '/') . '/' . ltrim($path, '/');
}

/* =========================
    SESSION HELPERS
========================= */

function session_get($key) {
    return $_SESSION[$key] ?? null;
}

function session_set($key, $value) {
    $_SESSION[$key] = $value;
}

function session_unset_key($key) {
    unset($_SESSION[$key]);
}

/* =========================
    Flash Message
========================= */

function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $data = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        session_unset_key('flash_type');
        session_unset_key('flash_message');
        return $data;
    }
    return null;
}

/* =========================
    SANITIZE
========================= */

function sanitize($data) {
    return htmlspecialchars(trim($data ?? ''), ENT_QUOTES);
}

/* =========================
    FILE UPLOAD
========================= */

function uploadFile($file, $folder, $allowed_types = ['jpg', 'jpeg', 'png', 'gif']) {

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error: ' . $file['error']];
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed_types)) {
        return ['success' => false, 'message' => 'File type not allowed'];
    }

    $filename = time() . '_' . basename($file['name']);
    $path = UPLOAD_DIR . $folder . '/' . $filename;

    if (!file_exists(UPLOAD_DIR . $folder)) {
        mkdir(UPLOAD_DIR . $folder, 0777, true);
    }

    if (move_uploaded_file($file['tmp_name'], $path)) {
        return ['success' => true, 'filename' => $filename];
    }

    return ['success' => false, 'message' => 'Failed to upload file'];
}

function deleteFile($filename, $folder) {
    $path = UPLOAD_DIR . $folder . '/' . $filename;
    return file_exists($path) ? unlink($path) : false;
}

/* =========================
    DATE + CURRENCY FORMAT
========================= */

function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

function formatCurrency($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/* =========================
    CHECK LOGIN
========================= */

function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        redirect('admin/pages/login.php');
    }
}

/* =========================
    PAGINATION
========================= */

function paginate($total_records, $records_per_page, $current_page) {
    return [
        'total_pages' => ceil($total_records / $records_per_page),
        'offset' => ($current_page - 1) * $records_per_page,
        'current_page' => $current_page
    ];
}

/* =========================
    DATABASE (PostgreSQL)
========================= */

function db_connect() {
    try {
        return new PDO(
            "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME,
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (PDOException $e) {
        die("DB Connection error: " . $e->getMessage());
    }
}

/* =========================
    Notification
========================= */

function get_recent_notifications() {
    try {
        $db = db_connect();
        $stmt = $db->query("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 5");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];
    }
}
