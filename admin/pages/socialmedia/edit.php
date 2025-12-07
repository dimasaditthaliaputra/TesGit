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

                        <?php if ($socialmedia['image']): ?>
                            <div class="mb-2">
                                <img src="<?php echo UPLOAD_URL . 'socialmedia/' . $socialmedia['image']; ?>"
                                    alt="Current Image"
                                    class="img-thumbnail"
                                    style="max-width: 200px;">
                                <p class="text-muted small mt-1">Current Image</p>
                            </div>
                        <?php endif; ?>

                        <input type="file"
                            class="form-control"
                            id="image"
                            name="image"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank to keep current image.</small>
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
    // Image validation (Max size 500KB, formats: JPG, PNG)
    document.getElementById("image").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 524288) {
                alert("File size is too large! Maximum 500KB allowed.");
                e.target.value = "";
                return;
            }
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Invalid file format! Please use JPG, JPEG, or PNG.");
                e.target.value = "";
                return;
            }
        }
    });
</script>
<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>