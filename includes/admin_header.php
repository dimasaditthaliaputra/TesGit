<?php
if (!isset($_SESSION['is_loggedin']) || $_SESSION['is_loggedin'] !== true) {
    header('Location: ' . ADMIN_URL . 'pages/auth/login.php');
    exit;
}
/**
 * FILE: includes/admin_header.php
 * FUNGSI: Header template untuk halaman admin dengan Mazer template
 */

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
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/select2/dist/css/select2.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/select2/dist/css/select2-bootstrap-5-theme.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/@fortawesome/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="<?= ADMIN_URL ?>assets/css/admin.css">

    <style>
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

                        <li class="sidebar-item has-sub">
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

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'news') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/news/index.php" class="submenu-link">
                                        <span>News</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'hardware') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/equipment/index.php" class="submenu-link">
                                        <span>Equipment</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'products') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/products/index.php" class="submenu-link">
                                        <span>Product</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'partners') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/partner/index.php" class="submenu-link">
                                        <span>Partners</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'pilars') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/pilars/index.php" class="submenu-link">
                                        <span>Pilars</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'project') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/project/index.php" class="submenu-link">
                                        <span>Project</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'member') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/member/index.php" class="submenu-link">
                                        <span>Member</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'content') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/content/index.php" class="submenu-link">
                                        <span>Content</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'facilities') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/facilities/index.php" class="submenu-link">
                                        <span>Facilities</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'ruangan') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/room/index.php" class="submenu-link">
                                        <span>Room</span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item has-sub <?php echo (strpos($_SERVER['PHP_SELF'], 'video') !== false || strpos($_SERVER['PHP_SELF'], 'image') !== false) ? 'active' : ''; ?>">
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
                        <li class="sidebar-item has-sub">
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
                                    <a href="<?php echo ADMIN_URL; ?>pages/booking/manage.php" class="submenu-link">
                                        <span>Room Bookings</span>
                                    </a>
                                </li>

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'booking') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/booking/status.php" class="submenu-link">
                                        <span>Status Status</span>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="sidebar-title">Configuration</li>

                        <li class="sidebar-item has-sub">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-gear"></i>
                                <span>User Management</span>
                            </a>
                            <ul class="submenu">

                                <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'staff') !== false) ? 'active' : ''; ?>">
                                    <a href="<?php echo ADMIN_URL; ?>pages/roles/index.php" class="submenu-link">
                                        <span>Roles</span>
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
                            <a href="<?php echo ADMIN_URL; ?>pages/auth/logout.php" class="sidebar-link" onclick="return confirm('Yakin ingin logout?')">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div id="main">
            <?php include __DIR__ . '/admin_navbar.php'; ?>
            <?php if ($flash): ?>
                <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show m-4" role="alert">
                    <?php echo $flash['message']; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="page-content">