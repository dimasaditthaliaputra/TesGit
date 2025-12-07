<?php

/**
 * FILE: admin/pages/socialmedia/edit.php
 * FUNCTION: Form page to edit an existing social media platform
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/SocialMediaController.php';

$page_title = 'Edit Social Media';
$controller = new SocialMediaController();

// Get ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get social media data
$socialmedia = $controller->getById($id);

if (!$socialmedia) {
    setFlashMessage('danger', 'Social Media data not found!');
    redirect('admin/pages/socialmedia/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Social Media</h3>
                <p class="text-subtitle text-muted">Edit social media platform data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/socialmedia/index.php">Social Media</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Social Media Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Platform Name <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="<?php echo htmlspecialchars($socialmedia['name']); ?>"
                            required
                            placeholder="Enter platform name (e.g., Facebook)">
                    </div>

                    <div class="mb-3">
                        <label for="icon" class="form-label">Icon (Font Awesome Class) <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="icon"
                            name="icon"
                            value="<?php echo htmlspecialchars($socialmedia['icon']); ?>"
                            required
                            placeholder="Enter icon class (e.g., fab fa-facebook)">
                        <small class="text-muted">Use Font Awesome icon class.</small>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image/Logo</label>

                        <input type="file"
                            class="form-control"
                            id="image"
                            name="image"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank to keep current image.</small>

                        <div id="image-preview-container" class="my-2" style="<?php echo $socialmedia['image'] ? 'display: block;' : 'display: none;'; ?>">
                            <img src="<?php echo UPLOAD_URL . 'socialmedia/' . $socialmedia['image']; ?>"
                                alt="Social Media Photo"
                                class="img-thumbnail"
                                id="img-preview"
                                style="max-width: 200px;">
                            <p class="text-muted small mt-1" id="img-caption">Current Social Media Photo</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/socialmedia/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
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
    $(document).ready(function() {
        $('#image').change(function(e) {
            const file = e.target.files[0];
            const container = $('#image-preview-container');
            let img = $('#img-preview');

            if (file) {
                if (file.size > 524288) {
                    alert("Ukuran file terlalu besar! Maksimal 500KB");
                    $(this).val('');
                    container.hide();
                    return;
                }

                const validTypes = ["image/jpeg", "image/jpg", "image/png"];
                if (!validTypes.includes(file.type)) {
                    alert("Format file tidak valid! Gunakan JPG, JPEG, atau PNG");
                    $(this).val('');
                    container.hide();
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    container.show();

                    if (!img.length) {
                        img = $('<img>')
                            .attr('id', 'img-preview')
                            .addClass('img-thumbnail')
                            .css('max-width', '200px');
                        container.append(img);

                        caption = $('<p>')
                            .attr('id', 'img-caption')
                            .addClass('text-muted small mt-1');
                        container.append(caption);
                    }

                    img.attr('src', e.target.result);
                }
                reader.readAsDataURL(file);
            } else {
                container.hide();
                img.attr('src', '');
            }
        });
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>