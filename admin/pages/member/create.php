<?php

/**
 * FILE: admin/pages/member/create.php
 * FUNCTION: Form page to add a new member, using a dropdown for Status, and Project checklist.
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberController.php';

$page_title = 'Add Member';
$controller = new MemberController();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

// Data Projects untuk form (kosong untuk create)
$member_projects = [];

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Member</h3>
                <p class="text-subtitle text-muted">Add new member data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/member/index.php">Member</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Add Member Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Member Name <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    required
                                    placeholder="Enter member name">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Member Email <span class="text-danger">*</span></label>
                                <input type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    required
                                    placeholder="Enter member email">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Member Phone Number <span class="text-danger">*</span></label>
                                <input type="number"
                                    class="form-control"
                                    id="phone"
                                    name="phone"
                                    required
                                    placeholder="Enter member phone number">
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Member Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label for="join_date" class="form-label">Member Join Date <span class="text-danger">*</span></label>
                                <input type="date"
                                    class="form-control"
                                    id="join-date"
                                    name="join_date">
                            </div>
                        </div>
                    </div>
                    
                    <?php 
                        include __DIR__ . '/member_project_form.php'; 
                    ?>

                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Member Image</label>
                        <input type="file"
                            class="form-control"
                            id="profile_image"
                            name="profile_image"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB</small>

                        <div id="image-preview-container" class="my-2">
                            <img src=""
                                alt="Image Preview"
                                class="img-thumbnail"
                                id="img-preview"
                                style="max-width: 200px;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/member/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Data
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
        $('#image-preview-container').hide();

        $('#profile_image').change(function(e) {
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