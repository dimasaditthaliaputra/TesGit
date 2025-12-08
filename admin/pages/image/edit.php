<?php

/**
 * FILE: admin/pages/image/edit.php
 * FUNGSI: Halaman form untuk mengedit data image
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ImageController.php';

$page_title = 'Edit Image';
$controller = new ImageController();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

$image = $controller->getById($id);

if (!$image) {
    setFlashMessage('danger', 'Data Image tidak ditemukan!');
    redirect('admin/pages/image/index.php');
}

ob_start();
?>

<style>
    .form-label {
        font-weight: 600;
    }

    #image-preview {
        max-height: 300px;
        width: auto;
        max-width: 100%;
        object-fit: contain;
        display: block;
        margin: 0 auto;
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
                <h3>Edit Image</h3>
                <p class="text-subtitle text-muted">Update image details or replace photo</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/image/index.php">Image</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Image Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="media_type" value="photo">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    value="<?php echo htmlspecialchars($image['title']); ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image File</label>
                                <input type="file"
                                    class="form-control"
                                    id="image"
                                    name="image"
                                    accept="image/png, image/jpeg, image/jpg, image/webp, image/gif">
                                <div class="form-text">Leave empty if you don't want to change the current image.</div>

                                <div id="image-preview-container" class="my-2" style="<?php echo $image['image_name'] ? 'display: block;' : 'display: none;'; ?>">
                                    <img src="<?php echo UPLOAD_URL . 'gallery/image/' . $image['image_name']; ?>"
                                        alt="Equipment Photo"
                                        class="img-thumbnail"
                                        id="img-preview"
                                        style="max-width: 200px;">
                                    <p class="text-muted small mt-1" id="img-caption">Current Equipment Photo</p>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control"
                                    id="description"
                                    name="description"
                                    rows="5"><?php echo htmlspecialchars($image['description']); ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="<?php echo ADMIN_URL; ?>pages/image/index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Image
                                </button>
                            </div>
                        </div>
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