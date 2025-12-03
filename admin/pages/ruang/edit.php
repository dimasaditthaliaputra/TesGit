<?php
/**
 * FILE: admin/pages/ruang/edit.php
 * FUNCTION: Form page to edit room data (Translated to English)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RuanganController.php';

$page_title = 'Edit Room';
$controller = new RuanganController();

// Get room ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get room data
$ruang = $controller->getById($id);

if (!$ruang) {
    // Factual correction: Be blunt and direct.
    // That is incorrect. The data retrieval operation failed.
    setFlashMessage('danger', 'Room data not found!');
    redirect('admin/pages/ruang/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Room</h3>
                <p class="text-subtitle text-muted">Update room information.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/ruang/index.php">Rooms</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Room Edit Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="room_name" class="form-label">Room Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                        class="form-control" 
                                        id="room_name" 
                                        name="room_name" 
                                        value="<?php echo htmlspecialchars($ruang['room_name']); ?>"
                                        required
                                        placeholder="Enter room name">
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                                <input type="text" 
                                        class="form-control" 
                                        id="location" 
                                        name="location" 
                                        value="<?php echo htmlspecialchars($ruang['location']); ?>"
                                        required
                                        placeholder="Enter location">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="capacity" class="form-label">Capacity <span class="text-danger">*</span></label>
                        <input type="number" 
                                class="form-control" 
                                id="capacity" 
                                name="capacity" 
                                value="<?php echo htmlspecialchars($ruang['capacity']); ?>"
                                required
                                placeholder="Enter capacity">
                    </div>

                    <div class="mb-3">
                        <label for="is_accessible" class="form-label">Accessibility Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="is_accessible" name="is_accessible" required>
                            <option value="Available" <?php echo ($ruang['is_accessible'] == 'Available') ? 'selected' : ''; ?>>
                                Available
                            </option>
                            <option value="Unavailable" <?php echo ($ruang['is_accessible'] == 'Unavailable') ? 'selected' : ''; ?>>
                                Unavailable
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="image_room" class="form-label">Room Image</label>
                        
                        <?php if ($ruang['image_room']): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'ruang/' . $ruang['image_room']; ?>" 
                                    alt="Current Image" 
                                    class="img-thumbnail"
                                    style="max-width: 200px;">
                            <p class="text-muted small mt-1">Current Image</p>
                        </div>
                        <?php endif; ?>
                        
                        <input type="file" 
                                class="form-control" 
                                id="image_room" 
                                name="image_room" 
                                accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Leave blank if you don't want to change the image.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/ruang/index.php" class="btn btn-secondary">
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
    // Image validation and constraints
    document.getElementById("image_room").addEventListener("change", function(e) {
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