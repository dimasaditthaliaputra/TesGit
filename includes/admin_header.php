<?php

require_once __DIR__ . '/../controllers/AuthController.php';

$auth = new AuthController();
$auth->checkRememberMeCookie();

if (!isset($_SESSION['is_loggedin']) || $_SESSION['is_loggedin'] !== true) {
    header('Location: ' . ADMIN_URL . 'pages/auth/login.php');
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    header('Location: ' . PUBLIC_URL . '403.php');
    exit;
}

require_once __DIR__ . '/../helpers/functions.php';
// Get flash message
$flash = getFlashMessage();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>assets/logo/logo.svg">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Lab InLET</title>

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/compiled/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/compiled/css/iconly.css">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/compiled/css/table-datatable-jquery.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/choices.js/public/assets/styles/choices.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/select2/dist/css/select2-bootstrap-5-theme.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/@fortawesome/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="<?= ADMIN_URL ?>assets/css/admin.css">

    <style>
        /* CSS styles untuk font (tetap sama) */
        .note-editor .note-editable {
            font-family: 'Roboto', sans-serif;
        }

        .note-editor .note-editable[style*="font-family: 'Roboto'"] {
            font-family: 'Roboto', sans-serif !important;
        }

        .note-editor .note-editable[style*="font-family: 'Open Sans'"] {
            font-family: 'Open Sans', sans-serif !important;
        }

        .note-editor .note-editable[style*="font-family: 'Poppins'"] {
            font-family: 'Poppins', sans-serif !important;
        }

        .note-editor .note-editable[style*="font-family: 'Montserrat'"] {
            font-family: 'Montserrat', sans-serif !important;
        }

        .note-editor .note-editable[style*="font-family: 'Lato'"] {
            font-family: 'Lato', sans-serif !important;
        }

        .note-editor .note-editable[style*="font-family: 'Inter'"] {
            font-family: 'Inter', sans-serif !important;
        }
    </style>

    <?php if (isset($additional_css)) echo $additional_css; ?>
</head>

<body>
    <!-- 3. Get type dan message dari controller -->
    <?php if ($flash): ?>
        <div id="flash-data"
            data-type="<?php echo $flash['type']; ?>"
            data-message="<?php echo $flash['message']; ?>">
        </div>
    <?php endif; ?>

    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper ">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                            <img src="<?php echo BASE_URL; ?>assets/logo/logo.svg" alt="Logo" style="width: 184px; height: auto; filter: brightness(0) invert(1);">
                        </div>
                        <div class="sidebar-toggler x">
                            <a href="#" class="sidebar-hide d-xl-none d-block">
                                <i class="bi bi-x bi-middle"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu Utama</li>

                        <li class="sidebar-item <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                            <a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php" class="sidebar-link">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <?php
                        // Array keyword untuk Articles Data
                        $articles_keywords = [
                            'publisharticles',
                            'article_member',
                        ];

                        $is_articles_active = '';
                        foreach ($articles_keywords as $keyword) {
                            if (strpos($_SERVER['PHP_SELF'], $keyword) !== false) {
                                $is_articles_active = 'active';
                                break;
                            }
                        }
                        ?>

                        <li class="sidebar-item has-sub <?php echo $is_articles_active; ?>">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-newspaper"></i>
                                <span>Articles</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'publisharticles') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/publisharticles/index.php" class="submenu-link">
                                        <span>Project Articles</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'article_member') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/article_member/index.php" class="submenu-link">
                                        <span>Member Articles</span>
                                    </a>
                                </li>
                            </ul>
                        </li>


                        <?php
                        // Array keyword untuk Gallery Data
                        $gallery_keywords = [
                            'video',
                            'image',
                        ];

                        $is_gallery_active = '';
                        foreach ($gallery_keywords as $keyword) {
                            if (strpos($_SERVER['PHP_SELF'], $keyword) !== false) {
                                $is_gallery_active = 'active';
                                break;
                            }
                        }
                        ?>
                        <li class="sidebar-item has-sub <?php echo $is_gallery_active; ?>">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-collection-fill"></i>
                                <span>Gallery</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'video') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/video/index.php" class="submenu-link">
                                        <span>Video</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'image') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/image/index.php" class="submenu-link">
                                        <span>Image</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <?php
                        // Array keyword untuk Content Management (TIDAK BOLEH ADA keyword artikel)
                        $content_keywords = [
                            'staff',
                            'news',
                            'equipments',
                            'products',
                            'partners',
                            'partner',
                            'pilar',
                            'subpilars',
                            'socialmedia',
                            'project',
                            'member',
                            'content',
                            'facilities',
                            'room'
                        ];

                        $is_content_active = '';
                        foreach ($content_keywords as $keyword) {
                            // Cek apakah keyword ada di URL
                            if (strpos($_SERVER['PHP_SELF'], $keyword) !== false) {
                                // Double check: Pastikan bukan bagian dari menu Articles
                                $is_article_page = (strpos($_SERVER['PHP_SELF'], 'publisharticles') !== false || strpos($_SERVER['PHP_SELF'], 'article_member') !== false);

                                // Jika keyword ditemukan DAN bukan halaman Articles
                                if (!$is_article_page) {
                                    $is_content_active = 'active';
                                    break;
                                }
                            }
                        }
                        ?>
                        <li class="sidebar-item has-sub <?php echo $is_content_active; ?>">
                            <a href="#" class='sidebar-link'>
                                <i class="bi-database"></i>
                                <span>Content Management</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'staff') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/staff/index.php" class="submenu-link">
                                        <span>Staff</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'member') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/member/index.php" class="submenu-link">
                                        <span>Member</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'project') !== false && strpos($_SERVER['PHP_SELF'], 'article_member') === false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/project/index.php" class="submenu-link">
                                        <span>Project</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'equipments') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/equipments/index.php" class="submenu-link">
                                        <span>Equipments</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'products') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/products/index.php" class="submenu-link">
                                        <span>Products</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'facilities') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/facilities/index.php" class="submenu-link">
                                        <span>Facilities</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'room') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/room/index.php" class="submenu-link">
                                        <span>Room</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'news') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/news/index.php" class="submenu-link">
                                        <span>News</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'content') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/content/index.php" class="submenu-link">
                                        <span>Content Pages</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'pilar') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/pilar/index.php" class="submenu-link">
                                        <span>Pillars</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'subpilars') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/subpilars/index.php" class="submenu-link">
                                        <span>Sub Pillars</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'partners') !== false || strpos($_SERVER['PHP_SELF'], 'partner') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/partner/index.php" class="submenu-link">
                                        <span>Partners</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'socialmedia') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/socialmedia/index.php" class="submenu-link">
                                        <span>Social Media</span>
                                    </a>
                                </li>
                            </ul>
                        </li>


                        <?php
                        // Array keyword untuk Transactional Data
                        $transactional_keywords = [
                            'contact',
                            'booking',
                        ];

                        $is_trans_active = '';
                        foreach ($transactional_keywords as $keyword) {
                            if (strpos($_SERVER['PHP_SELF'], $keyword) !== false) {
                                $is_trans_active = 'active';
                                break;
                            }
                        }
                        ?>
                        <li class="sidebar-item has-sub <?php echo $is_trans_active; ?>">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-building"></i>
                                <span>Transactional Data</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'contact') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/contact/index.php" class="submenu-link">
                                        <span>Guest Book</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'booking') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/booking/index.php" class="submenu-link">
                                        <span>Booking</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-title">Configuration</li>

                        <li class="sidebar-item <?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'institution') ? 'active' : ''; ?>">
                            <a href="<?php echo ADMIN_URL; ?>pages/institution/index.php" class="sidebar-link">
                                <i class="bi bi-sliders2-vertical"></i>
                                <span>Site Settings</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'attendance_settings') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo ADMIN_URL; ?>pages/attendance_settings/index.php" class="sidebar-link">
                                <i class="bi bi-clock-history"></i>
                                <span>Attendance Times</span>
                            </a>
                        </li>

                        <?php
                        // Array keyword untuk User Management
                        $user_keywords = [
                            'roles',
                            'users',
                        ];

                        $is_user_active = '';
                        foreach ($user_keywords as $keyword) {
                            if (strpos($_SERVER['PHP_SELF'], $keyword) !== false) {
                                $is_user_active = 'active';
                                break;
                            }
                        }
                        ?>
                        <li class="sidebar-item has-sub <?php echo $is_user_active; ?>">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-gear"></i>
                                <span>User Management</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'roles') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/roles/index.php" class="submenu-link">
                                        <span>Roles</span>
                                    </a>
                                </li>
                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'users') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/users/index.php" class="submenu-link">
                                        <span>Users</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-title">Others</li>

                        <li class="sidebar-item">
                            <a href="<?php echo BASE_URL; ?>" class="sidebar-link" target="_blank">
                                <i class="bi bi-globe"></i>
                                <span>View Website</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'logout') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo ADMIN_URL; ?>pages/auth/logout.php" class="sidebar-link" onclick="return confirm('Are you sure you want to logout?')">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div id="main">
            <?php include __DIR__ . '/admin_navbar.php'; ?>
            <div class="page-content">