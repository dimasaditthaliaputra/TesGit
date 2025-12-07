<?php

/**
 * FILE: admin/pages/image/create.php
 * FUNCTION: Halaman form khusus untuk menambah Image (upload Foto)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ImageController.php';

$page_title = 'Add Image';
$controller = new ImageController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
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
                <h3>Add Image</h3>
                <p class="text-subtitle text-muted">Upload new photo to gallery</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/image/index.php">Image</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Add Image Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data" id="form-image">
                    <input type="hidden" name="media_type" value="photo">

                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="title"
                            name="title"
                            required
                            placeholder="Enter image title">
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Image <span class="text-danger">*</span></label>
                        <input type="file"
                            class="form-control"
                            id="image"
                            name="image"
                            required
                            accept="image/png, image/jpeg, image/jpg, image/webp, image/gif">
                        <div class="form-text">Allowed formats: jpg, jpeg, png, webp, gif. Max size recommended: 500KB.</div>

                        <div class="mt-3 p-2 border rounded bg-light d-none" id="preview-container">
                            <p class="mb-2 text-muted small">Preview:</p>
                            <div class="text-center">
                                <img id="image-preview" src="#" alt="Image Preview" class="img-thumbnail">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter image description..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?php echo ADMIN_URL; ?>pages/image/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Image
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
    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('image');
        const previewContainer = document.getElementById('preview-container');
        const imagePreview = document.getElementById('image-preview');

        imageInput.addEventListener('change', function() {
            const file = this.files[0];

            if (file) {
                const fileType = file['type'];
                const validImageTypes = ['image/gif', 'image/jpeg', 'image/png', 'image/webp'];

                if (!validImageTypes.includes(fileType)) {
                    alert('File yang dipilih bukan gambar yang valid!');
                    this.value = '';
                    previewContainer.classList.add('d-none');
                    return;
                }

                if (file.size > 524288) {
                    alert("Ukuran file terlalu besar! Maksimal 500KB");
                    e.target.value = "";
                    previewContainer.classList.add('d-none');
                    return;
                }

                const reader = new FileReader();

                reader.addEventListener("load", function() {
                    imagePreview.setAttribute("src", this.result);
                    previewContainer.classList.remove('d-none');
                });

                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('d-none');
                imagePreview.setAttribute("src", "#");
            }
        });
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>