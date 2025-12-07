<?php

/**
 * FILE: admin/pages/pilar/create.php
 * FUNCTION: Form page to add a new pilar
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PilarController.php';

$page_title = 'Add Pilar';
$controller = new PilarController();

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
                <h3>Add Pilar</h3>
                <p class="text-subtitle text-muted">Add new pilar data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/pilar/index.php">Pilar</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Add Pilar Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Pilar Name <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="title"
                            name="title"
                            required
                            placeholder="Enter pilar name">
                    </div>

                    <div class="mb-3">
                        <label for="icon_image" class="form-label">Pilar Image</label>
                        <input type="file"
                            class="form-control"
                            id="icon_image"
                            name="icon_image"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            id="description"
                            name="description"
                            rows="5"
                            required
                            placeholder="Write a brief pilar description"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/pilar/index.php" class="btn btn-secondary">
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

<?php ob_start(); ?>
<script>
    // Preview image before upload
    document.getElementById("icon_image").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (500KB)
            if (file.size > 524288) {
                alert("File size is too large! Maximum 500KB");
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
<?php
echo ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>