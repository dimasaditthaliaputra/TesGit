<?php

/**
 * FILE: admin/pages/content/edit.php
 * FUNCTION: Form page to edit content
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContentController.php';

$page_title = 'Edit Content';
$controller = new ContentController();

// Get content ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get content data
$content = $controller->getById($id);

if (!$content) {
    setFlashMessage('danger', 'Content data not found!');
    redirect('admin/pages/content/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Content</h3>
                <p class="text-subtitle text-muted">Edit content data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/content/index.php">Content</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Content Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="mb-3">
                            <label for="content_title" class="form-label">Content Title <span class="text-danger">*</span></label>
                            <input type="text"
                                class="form-control"
                                id="content_title"
                                name="content_title"
                                value="<?php echo htmlspecialchars($content['content_title']); ?>"
                                required
                                placeholder="Enter content title">
                        </div>
                        <div class="mb-3">
                            <label for="content_key" class="form-label">Content Key (Theme/Slug) <span class="text-danger">*</span></label>
                            <input type="text"
                                class="form-control"
                                id="content_key"
                                name="content_key"
                                value="<?php echo htmlspecialchars($content['content_key']); ?>"
                                required
                                placeholder="Enter content key or theme">
                        </div>

                        <div class="mb-3">
                            <p class="text-muted small">Last Updated:
                                <strong><?php echo date('d F Y H:i:s', strtotime($content['last_updated'])); ?></strong>
                            </p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image_path" class="form-label">Content Image</label>

                        <input type="file"
                            class="form-control"
                            id="image_path"
                            name="image_path"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank to keep current image.</small>

                        <div id="image-preview-container" class="my-2" style="<?php echo $content['image_path'] ? 'display: block;' : 'display: none;'; ?>">
                            <img src="<?php echo UPLOAD_URL . 'content/' . $content['image_path']; ?>"
                                alt="Content Photo"
                                class="img-thumbnail"
                                id="img-preview"
                                style="max-width: 200px;">
                            <p class="text-muted small mt-1" id="img-caption">Current Content Photo</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="content_description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            id="content_description"
                            name="content_description"
                            rows="5"
                            required
                            placeholder="Write content description"><?php echo htmlspecialchars($content['content_description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/content/index.php" class="btn btn-secondary">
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
        $('#image_path').change(function(e) {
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