<?php

/**
 * FILE: admin/pages/institution/index.php
 * FUNCTION: Page to display and manage (Edit/Update) the single Institution Profile record.
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/InstitutionController.php';

$page_title = 'Edit Institution Profile';
$controller = new InstitutionController();

// 1. Fetch the first (or only) Institution record.
$institution_list = $controller->getAll()->fetchAll(PDO::FETCH_ASSOC);

// Check if data exists
if (!empty($institution_list)) {
    $institution_data = $institution_list[0];
    $id_profile_to_edit = $institution_data['id_profile'];
} else {
    // If no data exists, redirect to the create page
    setFlashMessage('warning', 'Institution Profile has not been created yet. Please create a new profile.');
    header('Location: ' . ADMIN_URL . 'pages/institution/create.php');
    exit;
}

// 2. Handle POST Request (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Call the update() method with the discovered ID
    $controller->update($id_profile_to_edit);

    // The controller should handle the redirect after the update.
    // We add an exit here just in case the controller doesn't redirect.
    exit;
}

// --- Additional CSS for Logo Preview ---
ob_start();
?>
<style>
    .logo-preview-container {
        border: 1px solid #ccc;
        padding: 5px;
        width: 150px;
        height: 150px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .logo-preview-container img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
</style>
<?php
$additional_css = ob_get_clean();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Institution Profile</h3>
                <p class="text-subtitle text-muted">Manage the main laboratory profile and contact details.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Institution Profile</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Profile Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="id_profile" value="<?= htmlspecialchars($institution_data['id_profile']) ?>">

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lab_name" class="form-label">Lab Name <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="lab_name"
                                    name="lab_name"
                                    required
                                    value="<?= htmlspecialchars($institution_data['lab_name']) ?>"
                                    placeholder="Enter laboratory name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="fk_head_of_lab_id" class="form-label">Head of Lab (Staff ID)</label>
                                <input type="number"
                                    class="form-control"
                                    id="fk_head_of_lab_id"
                                    name="fk_head_of_lab_id"
                                    value="<?= htmlspecialchars($institution_data['fk_head_of_lab_id']) ?>"
                                    placeholder="Enter Staff ID (FK)">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="address_city" class="form-label">City / Region <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="address_city"
                                    name="address_city"
                                    required
                                    value="<?= htmlspecialchars($institution_data['address_city']) ?>"
                                    placeholder="Example: Bandung, Jawa Barat">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="address_postal_code" class="form-label">Postal Code</label>
                                <input type="text"
                                    class="form-control"
                                    id="address_postal_code"
                                    name="address_postal_code"
                                    value="<?= htmlspecialchars($institution_data['address_postal_code']) ?>"
                                    placeholder="Example: 40292">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone_number" class="form-label">Phone Number</label>
                                <input type="text"
                                    class="form-control"
                                    id="phone_number"
                                    name="phone_number"
                                    value="<?= htmlspecialchars($institution_data['phone_number']) ?>"
                                    placeholder="Example: +628123456789">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email_contact" class="form-label">Email Contact</label>
                                <input type="email"
                                    class="form-control"
                                    id="email_contact"
                                    name="email_contact"
                                    value="<?= htmlspecialchars($institution_data['email_contact']) ?>"
                                    placeholder="Example: contact@lab.com">
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="address_street" class="form-label">Full Address (Street) <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="address_street" name="address_street" rows="3" placeholder="Enter full street address"><?= $institution_data['address_street'] ?></textarea>
                        <div class="form-text">Enter the full address including location description if necessary.</div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="operating_hours" class="form-label">Operating Hours</label>
                        <textarea class="form-control" id="operating_hours" name="operating_hours" rows="2" placeholder="Example: Monday - Friday, 08:00 - 16:00"><?= htmlspecialchars($institution_data['operating_hours']) ?></textarea>
                        <div class="form-text">Enter the days and times of operation.</div>
                    </div>

                    <div class="mb-3">
                        <label for="logo_image_path" class="form-label">Laboratory Logo</label>

                        <div class="logo-preview-container">
                            <?php if (!empty($institution_data['logo_image_path']) && file_exists(UPLOAD_DIR . 'institution/' . $institution_data['logo_image_path'])): ?>
                                <img src="<?= UPLOAD_URL . 'institution/' . htmlspecialchars($institution_data['logo_image_path']) ?>" alt="Current Logo" id="current_logo_preview">
                            <?php else: ?>
                                <i class="fas fa-building fa-4x text-muted" id="current_logo_placeholder"></i>
                            <?php endif; ?>
                        </div>

                        <input type="file"
                            class="form-control"
                            id="logo_image_path"
                            name="logo_image_path"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: **500 KB**. Leave blank if you don't want to change the logo.</small>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
ob_start();
?>
<script>
    var audio = new Audio("<?php echo ADMIN_URL; ?>assets/audio/success.mp3");

    $(document).ready(function() {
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

    // Constants for 500 KB limit (512,000 bytes)
    const MAX_FILE_SIZE = 512000;

    // Function for file validation and logo preview
    document.getElementById("logo_image_path").addEventListener("change", function(e) {
        const file = e.target.files[0];
        const previewImg = document.getElementById("current_logo_preview");
        const placeholder = document.getElementById("current_logo_placeholder");

        if (file) {
            // 1. File Size Validation (500 KB)
            if (file.size > MAX_FILE_SIZE) {
                alert("File size too large! Maximum 500 KB");
                e.target.value = "";
                return;
            }
            // 2. Allowed File Types
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Invalid file format! Use JPG, JPEG, or PNG");
                e.target.value = "";
                return;
            }

            // 3. Display Preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.querySelector('.logo-preview-container');

                if (placeholder && placeholder.parentNode === container) {
                    // If placeholder is visible, remove it
                    container.removeChild(placeholder);
                }

                let img = previewImg;
                if (!img) {
                    // If image element doesn't exist, create it
                    img = document.createElement('img');
                    img.id = 'current_logo_preview';
                    img.alt = 'New Logo';
                    container.appendChild(img);
                }

                img.src = e.target.result;
            };
            reader.readAsDataURL(file);

        } else {
            // If input is cleared and there was a file before, reset preview or show old logo
            // If there's an existing logo path, the current preview remains the old logo.
            // If the input is cleared, no action is needed on the displayed image as the old logo path is retained by the controller logic.
        }
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>