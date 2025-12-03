<?php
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
    
    <!-- Font Google - HARUS DI ATAS SEBELUM CSS LAIN -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Open+Sans:wght@400;700&family=Poppins:wght@400;700&family=Montserrat:wght@400;700&family=Lato:wght@400;700&family=Inter:wght@400;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/app.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/app-dark.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/table-datatable-jquery.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/iconly.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/extensions/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="../../../assets/mazer/extensions/summernote/summernote-lite.css">
    <link rel="stylesheet" crossorigin href="../../../assets/mazer/compiled/css/form-editor-summernote.css">
    <link rel="stylesheet" crossorigin href="../../../assets/mazer/compiled/css/app.css">
    <link rel="stylesheet" crossorigin href="../../../assets/mazer/compiled/css/app-dark.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo ADMIN_URL; ?>assets/css/admin.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS untuk memastikan font tersedia di Summernote -->
    <style>
        /* Pastikan font Google tersedia untuk Summernote */
        .note-editor .note-editable {
            font-family: 'Roboto', sans-serif;
        }
        
        /* Definisikan semua font yang akan digunakan */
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
                            <a href="<?php echo ADMIN_URL; ?>pages/alat/index.php" class="submenu-link">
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

                        <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'galery') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo ADMIN_URL; ?>pages/galery/index.php" class="submenu-link">
                                <span>Gallery</span>
                            </a>
                        </li>

                        <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'facilities') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo ADMIN_URL; ?>pages/facilities/index.php" class="submenu-link">
                                <span>Facilities</span>
                            </a>
                        </li>

                        <li class="submenu-item <?php echo (strpos($_SERVER['PHP_SELF'], 'ruangan') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo ADMIN_URL; ?>pages/ruang/index.php" class="submenu-link">
                                <span>Room</span>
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
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="fas fa-bars"></i>
                </a>
            </header>

            <!-- Flash Message -->
            <?php if ($flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $flash['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <div class="page-content">