<?php
require_once __DIR__ . '/../includes/config.php';

$page_title = '403 Forbidden';

$redirect_url = BASE_URL;

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        $redirect_url = ADMIN_URL . 'pages/dashboard/dashboard.php';
    } elseif ($_SESSION['role'] === 'lab_member') {
        $redirect_url = MEMBER_URL . 'pages/dashboard/dashboard.php'; 
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>assets/logo/logo.svg">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <style>
        .error-page {
            min-height: 100vh;
            background: linear-gradient(45deg, #0d6efd 0%, #0dcaf0 100%);
        }

        .error-container {
            max-width: 600px;
        }

        .error-code {
            font-size: 12rem;
            font-weight: 900;
            background: linear-gradient(to right, #fff, rgba(255, 255, 255, 0.5));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulse 2s infinite;
        }

        .error-message {
            color: rgba(255, 255, 255, 0.9);
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            transition: all 0.3s ease;
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
        }
    </style>
</head>

<body>
    <div class="error-page d-flex align-items-center justify-content-center">
        <div class="error-container text-center p-4">
            <h1 class="error-code mb-0">403</h1>
            <h2 class="display-6 error-message mb-3">Forbidden</h2>
            <p class="lead error-message mb-5">You don't have permission to access this page.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="<?php echo $redirect_url; ?>" class="btn btn-glass px-4 py-2">Return Home</a>
            </div>
        </div>
    </div>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>