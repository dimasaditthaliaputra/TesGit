<?php
/**
 * FILE: admin/pages/publish_articles/delete.php
 * FUNCTION: Menghapus data publish article
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PublishArticlesController.php';

// Ambil ID dari URL parameter
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Inisialisasi Controller
    $controller = new PublishArticlesController();
    
    // Panggil method delete di controller
    // Controller akan menangani proses hapus di DB, set flash message, dan redirect
    $controller->delete($id);
} else {
    // Jika ID tidak valid (0 atau bukan angka)
    setFlashMessage('danger', 'Invalid Article ID!');
    redirect('admin/pages/publish_articles/index.php');
}
?>