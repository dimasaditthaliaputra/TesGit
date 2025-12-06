<?php

/**
 * FILE: admin/pages/equipments/edit.php
 * FUNCTION: Form page to edit equipment
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/EquipmentsController.php';

$page_title = 'Edit Equipment';
$controller = new EquipmentsController();

// Get ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get equipment data
$equipments = $controller->getById($id);

if (!$equipments) {
    setFlashMessage('danger', 'Equipment data not found!');
    redirect('admin/pages/equipments/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Equipment</h3>
                <p class="text-subtitle text-muted">Update equipment information</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/equipments/index.php">Equipments</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Equipment Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="equipment_name" class="form-label">Equipment Name <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="equipment_name"
                                    name="equipment_name"
                                    value="<?php echo htmlspecialchars($equipments['equipment_name']); ?>"
                                    required
                                    placeholder="Enter equipment name">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="manufacture_year" class="form-label">Manufacture Year</label>
                                <input type="number" 
                                    class="form-control" 
                                    id="manufacture_year" 
                                    name="manufacture_year" 
                                    min="1900" 
                                    max="<?php echo date('Y'); ?>"
                                    value="<?php echo htmlspecialchars($equipments['manufacture_year']); ?>"
                                    placeholder="e.g., 2023">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Condition</label>
                        <select class="form-select" id="status" name="status">
                            <option value="Available" <?php echo ($equipments['status'] == 'Available') ? 'selected' : ''; ?>>Available</option>
                            <option value="Unavailable" <?php echo ($equipments['status'] == 'Unavailable') ? 'selected' : ''; ?>>Unavailable</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Equipment Image</label>

                        <?php if ($equipments['image_name']): ?>
                            <div class="mb-2">
                                <img src="<?php echo UPLOAD_URL . 'equipments/' . $equipments['image_name']; ?>"
                                    alt="Current Photo"
                                    class="img-thumbnail"
                                    style="max-width: 200px;">
                                <p class="text-muted small mt-1">Current Image</p>
                            </div>
                        <?php endif; ?>

                        <input type="file"
                            class="form-control"
                            id="image_name"
                            name="image_name"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank to keep current image.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            id="description"
                            name="description"
                            rows="5"
                            required
                            placeholder="Enter description"><?php echo htmlspecialchars($equipments['description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/equipments/index.php" class="btn btn-secondary">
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
    // Preview image before upload
    document.getElementById("image_name").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (500KB = 512000 bytes)
            if (file.size > 512000) {
                alert("File size too large! Maximum 500KB");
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