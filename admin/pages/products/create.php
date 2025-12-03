<?php
/**
 * FILE: admin/pages/products/create.php
 * FUNCTION: Form page to add a new product (Translated to English)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProductsController.php';

$page_title = 'Add Product';
$controller = new ProductsController();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Product</h3>
                <p class="text-subtitle text-muted">Add new product data.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/products/index.php">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Add Product Form</h5>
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
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="product_link" class="form-label">External Link (URL)</label>
                        <input type="url" class="form-control" id="product_link" name="product_link" 
                            placeholder="https://example.com/product">
                    </div>

                    <div class="mb-3">
                    <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                    <textarea class="form-control" 
                                id="description" 
                                name="description" 
                                rows="5" 
                                required
                                placeholder="Write a brief product description"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/products/index.php" class="btn btn-secondary">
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
$additional_js = '
<script>
    // Preview image before upload (Client-side validation)
    document.getElementById("image_name").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (2MB)
            if (file.size > 2097152) {
                alert("File size is too large! Maximum 2MB");
                e.target.value = "";
                return;
            }
            
            // Check file type
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Invalid file format! Use JPG, JPEG, or PNG");
                e.target.value = "";
                return;
            }
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>