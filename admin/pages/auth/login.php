<?php

/**
 * FILE: admin/login.php
 * FUNGSI: Halaman Login Admin
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AuthController.php';

if (isset($_SESSION['users_loggedin']) && $_SESSION['users_loggedin'] === true) {
    if ($_SESSION['role_name'] === 'admin') {
        header("Location: ../dashboard/dashboard.php");
    } else {
        header("Location: ../../../index.php");
    }
    exit;
}


// Inisialisasi Controller
$auth = new AuthController();

// Proses Login jika ada POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth->login();
}

// Ambil pesan flash (error) jika ada
require_once __DIR__ . '/../../../helpers/functions.php';
$flash = getFlashMessage();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - InLET</title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/app.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/auth.css">
</head>
<body>
    <div id="auth">
        <div class="row h-100">
            <div class="col-lg-5 col-12">
                <div id="auth-left">
                    <div class="auth-logo mb-4">
                        <a href="../login.php"><h3 class="text-primary">Lab InLET</h3></a>
                    </div>
                    
                    <h1 class="auth-title">Log in.</h1>
                    <p class="auth-subtitle mb-4">Masuk dengan data akun Anda.</p>

                    <?php if ($flash): ?>
                        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
                            <?= $flash['message'] ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="text" class="form-control form-control-xl" name="username" placeholder="Username" required>
                            <div class="form-control-icon">
                                <i class="bi bi-person"></i>
                            </div>
                        </div>
                        <div class="form-group position-relative has-icon-left mb-4">
                            <input type="password" class="form-control form-control-xl" name="password" placeholder="Password" required>
                            <div class="form-control-icon">
                                <i class="bi bi-shield-lock"></i>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary btn-block btn-lg shadow-lg mt-5">Log in</button>
                    </form>
                    
                    <div class="text-center mt-5 text-lg fs-4">
                        <p class="text-gray-600">Kembali ke <a href="index.php" class="font-bold">Halaman Utama</a>.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 d-none d-lg-block">
                <div id="auth-right">
                    </div>
            </div>
        </div>
    </div>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>