<?php

/**
 * FILE: admin/login.php
 * FUNGSI: Halaman Login Admin
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AuthController.php';

if (isset($_SESSION['is_loggedin']) && $_SESSION['is_loggedin'] === true) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../dashboard/dashboard.php");
    } else {
        header("Location: ../../../index.php");
    }
    exit;
}

$auth = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth->login();
}

require_once __DIR__ . '/../../../helpers/functions.php';
$flash = getFlashMessage();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In Admin - InLET</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/@fortawesome/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= ADMIN_URL ?>assets/css/admin.css">

    <style media="screen">
        *,
        *:before,
        *:after {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            background-color: var(--primary-color);
            position: relative;
        }

        .container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .background {
            width: 430px;
            height: 520px;
            position: absolute;
            transform: translate(-50%, -50%);
            left: 50%;
            top: 50%;
        }

        .background .shape {
            height: 200px;
            width: 200px;
            position: absolute;
            border-radius: 50%;
        }

        .shape:first-child {
            background: linear-gradient(to right,
                    #ff512f,
                    #f09819);
            left: -80px;
            top: -80px;
        }

        .shape:last-child {
            background: linear-gradient(#1845ad,
                    var(--primary-light));
            right: -30px;
            bottom: -80px;
        }

        .container-icon {
            position: absolute;
            top: 2rem;
            left: 2rem;
            margin: auto;
        }

        .container-icon img {
            width: 10rem;
            height: auto;
            filter: brightness(0) invert(1);
        }

        h3 {
            margin-top: 15px;
        }

        form {
            height: 520px;
            width: 30rem;
            background: linear-gradient(rgba(0, 70, 255, 0.7) 30%,
                    rgba(255, 255, 255, 0.2));
            border-radius: 24px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 40px rgba(8, 7, 16, 0.6);
            padding: 50px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        form * {
            color: #ffffff;
            letter-spacing: 0.5px;
            outline: none;
            border: none;
        }

        form h3 {
            font-size: 32px;
            font-weight: 500;
            line-height: 42px;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 30px;
            font-size: 16px;
            font-weight: 500;
        }

        input {
            display: block;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.09);
            border-radius: 40px;
            padding: 0 10px;
            margin-top: 8px;
            font-size: 14px;
            font-weight: 300;
            padding: 15px 20px;
        }

        ::placeholder {
            color: #e5e5e5;
        }

        .remember-me-container {
            display: flex;
            align-items: center;
            margin-top: 20px;
            margin-left: 5px;
        }

        .remember-me-container input[type="checkbox"] {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin: 0;
            margin-right: 8px;
            background-color: transparent;
            border: none;
            border-radius: 12px;
            padding: 0;
        }

        .remember-me-label {
            margin-top: 0;
            font-size: 14px;
            font-weight: 500;
        }

        button {
            margin-top: 30px;
            width: 100%;
            background: linear-gradient(to right,
                    #ff512f,
                    #f09819);
            color: var(--text-light);
            padding: 15px 0;
            font-size: 18px;
            font-weight: 600;
            border-radius: 16px;
            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.15),
                inset 0 2px 6px rgba(255, 255, 255, 0.25),
                inset 0 -3px 8px rgba(0, 0, 0, 0.18) !important;
            cursor: pointer;
            transition: background 0.3s ease-in-out, transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        button:hover {
            background: linear-gradient(to right,
                    #e84929,
                    #d18617);

            transform: translateY(-1px);
            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.25),
                /* Opsional: Bayangan sedikit lebih kuat */
                inset 0 2px 6px rgba(255, 255, 255, 0.25),
                inset 0 -3px 8px rgba(0, 0, 0, 0.18) !important;
        }
    </style>
</head>

<body>
    <div class="background">
        <div class="shape"></div>
        <div class="shape"></div>
    </div>
    <div class="container-icon">
        <img src="<?php echo BASE_URL; ?>assets/logo/logo.svg" alt="Logo">
    </div>

    <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
            <?= $flash['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="container">
        <form method="POST">
            <h3>Sign In Here</h3>

            <label for="username">Username</label>
            <input type="text" placeholder="Username" name="username" id="username">

            <label for="password">Password</label>
            <input type="password" placeholder="Password" name="password" id="password">

            <div class="remember-me-container">
                <input type="checkbox" name="remember_me" id="remember_me" value="1">
                <label for="remember_me" class="remember-me-label">Remember Me</label>
            </div>

            <button type="submit">Sign In</button>
        </form>
    </div>
</body>

</html>