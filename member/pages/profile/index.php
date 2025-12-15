<?php
// FILE: member/pages/profile/index.php

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProfileController.php';

$controller = new ProfileController();

// 1. Fetch Profile Data
$profile = $controller->index();

// 2. Handle POST Request (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $controller->handleProfileUpdate();
    } elseif (isset($_POST['update_password'])) {
        $controller->handlePasswordUpdate();
    }
    exit;
}
?>

<?php
// Include header member
include __DIR__ . '/../../../includes/member_header.php';
?>

<style>
    /* --- Modern Typography & Variables --- */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap');

    :root {
        --primary-light: #eef2ff; /* Very soft blue for backgrounds */
        --text-main: #1f2937;     /* Dark Gray for Headings */
        --text-body: #4b5563;     /* Medium Gray for content */
        --text-muted: #9ca3af;    /* Light Gray for placeholders */
        --border-color: #e5e7eb;
        --card-bg: #ffffff;
        --body-bg: #f3f4f6;
        --radius-card: 16px;
        --radius-input: 8px;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--body-bg);
        color: var(--text-body);
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Poppins', sans-serif;
        color: var(--text-main);
    }

    /* --- Cards --- */
    .profile-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        height: 100%;
        transition: box-shadow 0.3s ease;
    }

    .profile-card:hover {
        box-shadow: var(--shadow-md);
    }

    /* --- Left Column Specifics --- */
    .profile-header-bg {
        height: 120px;
        background: var(--primary-color);
        width: 100%;
    }

    .main-avatar {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        background-color: #fff;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* --- Info List Items --- */
    .info-item {
        display: flex;
        align-items: center;
        padding: 12px;
        margin-bottom: 8px;
        border-radius: var(--radius-input);
        transition: background-color 0.2s;
    }

    .info-item:hover {
        background-color: var(--primary-light);
    }

    .icon-box {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .bg-soft-primary { background: rgba(67, 94, 190, 0.1); color: var(--primary-color); }
    .bg-soft-info    { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    .bg-soft-warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }

    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        font-weight: 600;
        margin-bottom: 2px;
    }

    .info-value {
        font-size: 0.9rem;
        color: var(--text-main);
        font-weight: 500;
    }

    /* --- Form Elements --- */
    .nav-pills-custom {
        background-color: #f8fafc;
        padding: 6px;
        border-radius: 12px;
        display: inline-flex;
        width: 100%;
    }

    .nav-pills-custom .nav-item {
        flex: 1;
        text-align: center;
    }

    .nav-pills-custom .nav-link {
        color: var(--text-body);
        font-weight: 500;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .nav-pills-custom .nav-link.active {
        background-color: #fff;
        color: var(--primary-color);
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        font-weight: 600;
    }

    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-main);
        margin-bottom: 0.5rem;
    }

    .form-control {
        border-radius: var(--radius-input);
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        font-size: 0.9rem;
        color: var(--text-main);
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
        outline: none;
    }

    .form-control::placeholder {
        color: #d1d5db;
    }

    .btn-primary {
        background-color: var(--primary-color);
        border: none;
        padding: 10px 24px;
        border-radius: var(--radius-input);
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-primary:hover {
        background-color: #364b98; /* Darker shade of primary */
        transform: translateY(-1px);
    }

    /* --- Avatar Upload --- */
    .avatar-preview-small {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
        border: 1px solid var(--border-color);
    }

     .bi,
    [class^="bi-"],
    [class*=" bi-"] {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
        vertical-align: middle !important;
    }

    .bi::before,
    [class^="bi-"]::before,
    [class*=" bi-"]::before {
        display: inline-block !important;
        margin: 0 !important;
    }
</style>

<div class="page-heading mb-4">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold m-0">Profile Settings</h3>
            <p class="text-muted small m-0 mt-1">Manage your account information and security preferences.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-md-end mb-0 bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Profile</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="profile-card">
            <div class="profile-header-bg"></div>

            <div class="card-body text-center pt-0 px-4 pb-4 position-relative" style="margin-top: -55px;">
                <div class="d-flex justify-content-center mb-3">
                    <div style="width: 110px; height: 110px; position: relative;">
                        <?php if (!empty($profile['profile_image'])): ?>
                            <img src="<?php echo UPLOAD_URL . 'member/' . htmlspecialchars($profile['profile_image']); ?>"
                                 alt="Avatar" class="main-avatar">
                        <?php else: ?>
                            <div class="main-avatar d-flex align-items-center justify-content-center text-primary fs-1">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>

                        <span class="position-absolute translate-middle p-2 bg-<?php echo ($profile['status'] == 'Active' ? 'success' : 'danger'); ?> border border-white rounded-circle"
                              style="left: 85%; top: 85%; width: 20px; height: 20px;"
                              title="<?php echo htmlspecialchars($profile['status']); ?>">
                        </span>
                    </div>
                </div>

                <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($profile['name']); ?></h5>
                <p class="text-muted small mb-3"><?php echo htmlspecialchars($profile['role_name']); ?></p>

                <hr class="border-light my-4">

                <div class="d-flex flex-column gap-2 text-start">
                    <div class="info-item">
                        <div class="icon-box bg-soft-primary me-3">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="overflow-hidden w-100">
                            <div class="info-label">Email Address</div>
                            <div class="info-value text-truncate" title="<?php echo htmlspecialchars($profile['member_email']); ?>">
                                <?php echo htmlspecialchars($profile['member_email']); ?>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon-box bg-soft-info me-3">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <div class="info-label">Mobile Phone</div>
                            <div class="info-value">
                                <?php echo htmlspecialchars($profile['phone']); ?>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="icon-box bg-soft-warning me-3">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>
                        <div>
                            <div class="info-label">Joined Date</div>
                            <div class="info-value">
                                <?php echo date('d M Y', strtotime($profile['join_date'])); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="profile-card p-4">
            
            <ul class="nav nav-pills nav-pills-custom mb-4" id="pills-tab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active w-100" id="pills-edit-tab" data-bs-toggle="pill" data-bs-target="#pills-edit" type="button" role="tab">
                        <i class="bi bi-pencil-square me-2"></i>Edit Details
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link w-100" id="pills-security-tab" data-bs-toggle="pill" data-bs-target="#pills-security" type="button" role="tab">
                        <i class="bi bi-shield-lock me-2"></i>Security
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                
                <div class="tab-pane fade show active" id="pills-edit" role="tabpanel">
                    <form action="index.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="update_profile" value="1">

                        <div class="d-flex align-items-center gap-4 p-4 mb-4 bg-light rounded-3 border border-dashed">
                            <div style="width: 80px; height: 80px; flex-shrink: 0;">
                                <?php if (!empty($profile['profile_image'])): ?>
                                    <img src="<?php echo UPLOAD_URL . 'member/' . htmlspecialchars($profile['profile_image']); ?>"
                                         id="preview-img-form" class="avatar-preview-small">
                                <?php else: ?>
                                    <div class="avatar-preview-small bg-white d-flex align-items-center justify-content-center text-primary border">
                                        <i class="bi bi-person-fill h2 m-0"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <label for="profile_image" class="form-label mb-1">Change Avatar</label>
                                <input type="file" class="form-control form-control-sm" id="profile_image" name="profile_image" accept="image/png, image/jpeg, image/jpg" onchange="previewImage(event)">
                                
                                <div id="file-error" class="text-danger small fw-semibold mt-2" style="display: none;"></div>
                                
                                <p class="text-muted small mt-1 mb-0">
                                    <i class="bi bi-info-circle me-1"></i>Max size: 500KB. Formats: JPG, PNG.
                                </p>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-at"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-1" id="username" name="username" value="<?php echo htmlspecialchars($profile['username']); ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($profile['member_email']); ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($profile['name']); ?>" required>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($profile['phone']); ?>" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 pt-3">
                            <button type="submit" class="btn btn-primary shadow-sm">
                                <i class="bi bi-check-lg me-2"></i>Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <div class="tab-pane fade" id="pills-security" role="tabpanel">
                    <form action="index.php" method="POST">
                        <input type="hidden" name="update_password" value="1">

                        <div class="alert alert-light-warning border-0 d-flex align-items-start mb-4 rounded-3 p-3" role="alert" style="background-color: #fffbeb;">
                            <i class="bi bi-exclamation-triangle-fill text-warning me-3 fs-5 mt-1"></i>
                            <div>
                                <h6 class="alert-heading fw-bold mb-1 text-dark" style="font-size: 0.9rem;">Password Requirements</h6>
                                <p class="small text-muted mb-0">
                                    Ensure your account stays secure by using a strong password. It must be at least 8 characters long and include a mix of letters and numbers.
                                </p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="old_password" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="old_password" name="old_password" placeholder="Enter current password" required>
                            </div>

                            <div class="col-md-6">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Min. 8 characters" required>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Re-enter new password" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4 pt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-shield-check me-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<?php
ob_start();
?>

<script>
    var audio = new Audio("<?php echo ADMIN_URL; ?>assets/audio/success.mp3");

    $(document).ready(function() {
        // 4. Menampilkan notifikasi dari flash message
        const flashData = $('#flash-data');
        if (flashData.length) {
            const type = flashData.data('type');
            const message = flashData.data('message');

            let iconType = 'info';
            let titleText = 'Notification';

            if (type === 'success') {
                iconType = 'success';
                titleText = 'Success!';
            } else if (type === 'danger') {
                iconType = 'error';
                titleText = 'Gagal!';
            } else if (type === 'warning') {
                iconType = 'warning';
                titleText = 'Peringatan!';
            }

            // Buat objek audio
            const playPromise = audio.play();

            if (playPromise !== undefined) {
                playPromise.then(_ => {}).catch(error => {
                    console.warn(`Audio blocked by browser (Type: ${type}).`, error);
                });
            }
            Swal.fire({
                icon: iconType,
                title: titleText,
                text: message,
                showConfirmButton: false,
                timer: 2000
            });
        }
    });
    
    function previewImage(event) {
        const input = event.target;
        const file = input.files[0];
        const errorElement = document.getElementById('file-error');
        const previewElement = document.getElementById('preview-img-form');
        const maxSize = 500 * 1024; // 500KB

        // Reset state
        errorElement.style.display = 'none';
        errorElement.innerText = '';
        input.classList.remove('is-invalid');

        if (file) {
            // Validation
            if (file.size > maxSize) {
                errorElement.innerText = "File is too large! Maximum allowed size is 500KB.";
                errorElement.style.display = 'block';
                input.classList.add('is-invalid'); // Bootstrap invalid style
                input.value = ''; // Clear input
                return;
            }

            // Preview
            const reader = new FileReader();
            reader.onload = function() {
                if (previewElement) {
                    previewElement.src = reader.result;
                }
            };
            reader.readAsDataURL(file);
        }
    }
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/member_footer.php';
?>