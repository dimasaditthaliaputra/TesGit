<?php
/**
 * FILE: includes/member_header.php
 * FUNGSI: Header & Sidebar khusus untuk Member (Mahasiswa) - Styled like Admin
 */

require_once __DIR__ . '/../helpers/functions.php'; 
// Get flash message
$flash = getFlashMessage();

// Pastikan session nama user tersedia
$member_name = $_SESSION['username'] ?? 'Member';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>assets/logo/logo.svg">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Member Area InLET</title>
    
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/app.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/iconly.css">

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/compiled/css/table-datatable-jquery.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/extensions/sweetalert2/sweetalert2.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/mazer/extensions/@fortawesome/fontawesome-free/css/all.min.css">

    <link rel="stylesheet" href="<?php echo ADMIN_URL; ?>assets/css/admin.css">

    <?php if (isset($additional_css)) echo $additional_css; ?>
</head>
<body>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="logo">
                             <img src="<?php echo BASE_URL; ?>assets/logo/logo.svg" alt="Logo" style="width: 184px; height: auto; filter: brightness(0) invert(1);">
                        </div>
                        <div class="sidebar-toggler x">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Menu Member</li>
                        
                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'dashboard.php') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo MEMBER_URL; ?>pages/dashboard/dashboard.php" class="sidebar-link">
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard Saya</span>
                            </a>
                        </li>

                        <li class="sidebar-title">Aktivitas</li>

                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'absensi') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo MEMBER_URL; ?>pages/absence/index.php" class="sidebar-link">
                                <i class="fas fa-user-clock"></i>
                                <span>Absensi</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'project.php') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo MEMBER_URL; ?>pages/project/index.php" class="sidebar-link">
                                <i class="fas fa-tasks"></i>
                                <span>Proyek Saya</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'req_permission') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo MEMBER_URL; ?>pages/permission/index.php" class="sidebar-link">
                                <i class="fas fa-file-signature"></i>
                                <span>Request Permission</span>
                            </a>
                        </li>

                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'log_permission') !== false) ? 'active' : ''; ?>">
                            <a href="<?php echo MEMBER_URL; ?>pages/permission/logPermission.php" class="sidebar-link">
                                <i class="fas fa-clipboard-list"></i>
                                <span>Log Permission</span>
                            </a>
                        </li>

                        <li class="sidebar-title">Akun</li>
                        
                        <li class="sidebar-item <?php echo (strpos($_SERVER['PHP_SELF'], 'profile') !== false) ? 'active' : ''; ?> ">
                            <a href="<?php echo MEMBER_URL; ?>pages/profile/index.php" class="sidebar-link">
                                <i class="bi bi-person"></i>
                                <span>Profil Saya</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="<?php echo ADMIN_URL; ?>pages/auth/logout.php" class="sidebar-link text-danger" onclick="return confirm('Yakin ingin logout?')">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div id="main">
            <?php include __DIR__ . '/member_navbar.php'; ?>
            
            <?php if (isset($flash) && $flash): ?>
            <div class="alert alert-<?php echo $flash['type']; ?> alert-dismissible fade show mb-4" role="alert">
                <?php echo $flash['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>

            <div class="page-content">