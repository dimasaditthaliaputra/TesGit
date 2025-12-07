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

                        <?php if ($content['image_path']): ?>
                            <div class="mb-2">
                                <img src="<?php echo UPLOAD_URL . 'content/' . $content['image_path']; ?>"
                                    alt="Current Image"
                                    class="img-thumbnail"
                                    style="max-width: 200px;">
                                <p class="text-muted small mt-1">Current Image</p>
                            </div>
                        <?php endif; ?>

                        <input type="file"
                            class="form-control"
                            id="image_path"
                            name="image_path"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank to keep current image.</small>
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
$additional_js = '
<script>
    // Image validation before upload
    document.getElementById("image_path").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (500KB)
            if (file.size > 524288) {
                alert("File size is too large! Maximum 500KB allowed.");
                e.target.value = "";
                return;
            }
            
            // Check file type
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Invalid file format! Please use JPG, JPEG, or PNG.");
                e.target.value = "";
                return;
            }
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>