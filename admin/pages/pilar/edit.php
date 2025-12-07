<?php

/**
 * FILE: admin/pages/pilar/edit.php
 * FUNCTION: Form page to edit a pilar
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PilarController.php';

$page_title = 'Edit Pilar';
$controller = new PilarController();

// Get pilar ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get pilar data
$pilar = $controller->getById($id);

if (!$pilar) {
    setFlashMessage('danger', 'Pilar data not found!');
    redirect('admin/pages/pilar/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Pilar</h3>
                <p class="text-subtitle text-muted">Edit pilar data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/pilar/index.php">Pilar</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Pilar Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Pilar Name <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="title"
                            name="title"
                            value="<?php echo htmlspecialchars($pilar['title']); ?>"
                            required
                            placeholder="Enter pilar name">
                    </div>

                    <div class="mb-3">
                        <label for="icon_image" class="form-label">Pilar Image</label>

                        <div id="image-preview-container" class="mb-2">
                            <?php if ($pilar['icon_image'] && file_exists(UPLOAD_DIR . 'pilar/' . $pilar['icon_image'])): ?>
                                <img src="<?php echo UPLOAD_URL . 'pilar/' . $pilar['icon_image']; ?>"
                                    alt="Current Image"
                                    class="img-thumbnail"
                                    id="img-preview"
                                    style="max-width: 200px;">
                                <p class="text-muted small mt-1" id="img-caption">Current image</p>
                            <?php endif; ?>
                        </div>

                        <input type="file"
                            class="form-control"
                            id="icon_image"
                            name="icon_image"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank if you don't want to change the image.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            id="description"
                            name="description"
                            rows="5"
                            required
                            placeholder="Write a brief pilar description"><?php echo htmlspecialchars($pilar['description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/pilar/index.php" class="btn btn-secondary">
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
    // Preview image before upload
    document.getElementById("icon_image").addEventListener("change", function(e) {
        const file = e.target.files[0];
        
        if (file) {
            // Check file size (2MB)
            if (file.size > 524288) {
                alert("File size is too large! Maximum 500KB");
                e.target.value = "";
                return;
            }
        
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Invalid file format! Use JPG, JPEG, or PNG");
                e.target.value = "";
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.getElementById('image-preview-container');
                let img = document.getElementById('img-preview');
                let caption = document.getElementById('img-caption');

                // Create image element if it doesn't exist (i.e., if no old image was present)
                if (!img) {
                    img = document.createElement('img');
                    img.id = 'img-preview';
                    img.className = 'img-thumbnail';
                    img.style.maxWidth = '200px';
                    container.appendChild(img);

                    caption = document.createElement('p');
                    caption.id = 'img-caption';
                    caption.className = 'text-muted small mt-1';
                    container.appendChild(caption);
                }

                img.src = e.target.result;
                caption.innerText = 'New Image Preview';
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>