<?php

/**
 * FILE: admin/pages/products/edit.php
 * FUNCTION: Form page to edit product data (Translated to English)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProductsController.php';

$page_title = 'Edit Product';
$controller = new ProductsController();

// Get product ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get product data
$products = $controller->getById($id);

if (!$products) {
    // Factual correction: Be blunt and direct.
    setFlashMessage('danger', 'Product data not found!');
    redirect('admin/pages/products/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Product</h3>
                <p class="text-subtitle text-muted">Update existing product data.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/products/index.php">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Product Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="product_name"
                                    name="product_name"
                                    value="<?php echo htmlspecialchars($products['product_name']); ?>"
                                    required
                                    placeholder="Enter product name">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="release_date" class="form-label">Release Date <span class="text-danger">*</span></label>
                                <input type="date"
                                    class="form-control"
                                    id="release_date"
                                    name="release_date"
                                    value="<?php echo htmlspecialchars($products['release_date']); ?>"
                                    required
                                    placeholder="Enter release date">
                            </div>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Product Image</label>

                        <input type="file"
                            class="form-control"
                            id="image_name"
                            name="image_name"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank to keep current image.</small>

                        <div id="image-preview-container" class="my-2" style="<?php echo $products['image_name'] ? 'display: block;' : 'display: none;'; ?>">
                            <img src="<?php echo UPLOAD_URL . 'products/' . $products['image_name']; ?>"
                                alt="Product Photo"
                                class="img-thumbnail"
                                id="img-preview"
                                style="max-width: 200px;">
                            <p class="text-muted small mt-1" id="img-caption">Current Product Photo</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="product_link" class="form-label">External Link (URL)</label>
                        <input type="url" class="form-control" id="product_link" name="product_link"
                            value="<?php echo htmlspecialchars($products['product_link']); ?>"
                            placeholder="https://example.com/product">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            id="description"
                            name="description"
                            rows="5"
                            required
                            placeholder="Write a brief product description"><?php echo htmlspecialchars($products['description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/products/index.php" class="btn btn-secondary">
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
        $('#image_name').change(function(e) {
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