<?php

/**
 * FILE: admin/pages/room/edit.php
 * FUNCTION: Form page to edit room data (Translated to English)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RoomController.php';

$page_title = 'Edit Room';
$controller = new RoomController();

// Get room ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get room data
$room = $controller->getById($id);

if (!$room) {
    // Factual correction: Be blunt and direct.
    // That is incorrect. The data retrieval operation failed.
    setFlashMessage('danger', 'Room data not found!');
    redirect('admin/pages/room/index.php');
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
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/room/index.php">Rooms</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Room Edit Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="room_name" class="form-label">Room Name <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="room_name"
                            name="room_name"
                            value="<?php echo htmlspecialchars($room['room_name']); ?>"
                            required
                            placeholder="Enter room name">
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="location"
                            name="location"
                            value="<?php echo htmlspecialchars($room['location']); ?>"
                            required
                            placeholder="Enter location">
                    </div>

                    <div class="mb-3">
                        <label for="capacity" class="form-label">Capacity <span class="text-danger">*</span></label>
                        <input type="number"
                            class="form-control"
                            id="capacity"
                            name="capacity"
                            value="<?php echo htmlspecialchars($room['capacity']); ?>"
                            required
                            placeholder="Enter capacity">
                    </div>

                    <div class="mb-3">
                        <label for="is_accessible" class="form-label">Accessibility Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="is_accessible" name="is_accessible" required>
                            <option value="Available" <?php echo ($room['is_accessible'] == 'Available') ? 'selected' : ''; ?>>
                                Available
                            </option>
                            <option value="Unavailable" <?php echo ($room['is_accessible'] == 'Unavailable') ? 'selected' : ''; ?>>
                                Unavailable
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="image_room" class="form-label">Room Image</label>

                        <input type="file"
                            class="form-control"
                            id="image_room"
                            name="image_room"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank if you don't want to change the image.</small>

                        <div id="image-preview-container" class="my-2" style="<?php echo $room['image_room'] ? 'display: block;' : 'display: none;'; ?>">
                            <img src="<?php echo UPLOAD_URL . 'room/' . $room['image_room']; ?>"
                                alt="Content Photo"
                                class="img-thumbnail"
                                id="img-preview"
                                style="max-width: 200px;">
                            <p class="text-muted small mt-1" id="img-caption">Current Content Photo</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/room/index.php" class="btn btn-secondary">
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
        $('#image_room').change(function(e) {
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