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

$currentImageSrc = '';
$hasImage = false;

if (!empty($image['image_name'])) {
    $currentImageSrc = UPLOAD_URL . 'gallery/image/' . $image['image_name'];
    $hasImage = true;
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

                                <div class="mt-3 p-3 border rounded bg-light text-center" id="preview-container">
                                    <p class="mb-2 text-muted small text-start">Preview:</p>

                                    <?php if ($hasImage): ?>
                                        <img id="image-preview" src="<?php echo $currentImageSrc; ?>" alt="Current Image" class="img-thumbnail">
                                    <?php else: ?>
                                        <img id="image-preview" src="#" alt="No Image" class="img-thumbnail d-none">
                                        <p class="text-muted" id="no-image-text">No image uploaded yet.</p>
                                    <?php endif; ?>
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
    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const noImageText = document.getElementById('no-image-text');

        const originalSrc = imagePreview.getAttribute('src');
        const hadImageInitially = !imagePreview.classList.contains('d-none');

        imageInput.addEventListener('change', function() {
            const file = this.files[0];

            if (file) {
                const validTypes = ['image/gif', 'image/jpeg', 'image/png', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Invalid file type selected.');
                    this.value = '';
                    return;
                }

                if (file.size > 524288) {
                    alert("Ukuran file terlalu besar! Maksimal 500KB");
                    e.target.value = "";
                    previewContainer.classList.add('d-none');
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.setAttribute('src', e.target.result);
                    imagePreview.classList.remove('d-none');
                    if (noImageText) noImageText.classList.add('d-none');
                }
                reader.readAsDataURL(file);
            } else {
                if (hadImageInitially) {
                    imagePreview.setAttribute('src', originalSrc);
                    imagePreview.classList.remove('d-none');
                } else {
                    imagePreview.classList.add('d-none');
                    if (noImageText) noImageText.classList.remove('d-none');
                }
            }
        });
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>