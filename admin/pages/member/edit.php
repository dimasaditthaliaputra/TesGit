<?php

/**
 * FILE: admin/pages/member/edit.php
 * FUNCTION: Form page to edit a member, using a dropdown for Status.
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberController.php';

$page_title = 'Edit Member';
$controller = new MemberController();

// Get member ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get member data
$member = $controller->getById($id);

if (!$member) {
    setFlashMessage('danger', 'Member data not found!');
    redirect('admin/pages/member/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Member</h3>
                <p class="text-subtitle text-muted">Edit member data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/member/index.php">Member</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Member Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Member Name <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="name"
                                    name="name"
                                    value="<?php echo htmlspecialchars($member['name']); ?>"
                                    required
                                    placeholder="Enter member name">
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    value="<?php echo htmlspecialchars($member['email']); ?>"
                                    required
                                    placeholder="Enter member email">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="number"
                                    class="form-control"
                                    id="phone"
                                    name="phone"
                                    value="<?php echo htmlspecialchars($member['phone']); ?>"
                                    required
                                    placeholder="Enter member phone number">
                            </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="Active" <?php echo ($member['status'] == 'Active' ? 'selected' : ''); ?>>Active</option>
                                    <option value="Inactive" <?php echo ($member['status'] == 'Inactive' ? 'selected' : ''); ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="join_date" class="form-label">Member Join Date <span class="text-danger">*</span></label>
                                <input type="date"
                                    class="form-control"
                                    id="join_date"
                                    name="join_date"
                                    value="<?php echo htmlspecialchars($member['join_date']); ?>">
                            </div>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Member Image</label>

                        <?php if ($member['profile_image']): ?>
                            <div class="mb-2">
                                <img src="<?php echo UPLOAD_URL . 'member/' . $member['profile_image']; ?>"
                                    alt="Current Photo"
                                    class="img-thumbnail"
                                    style="max-width: 200px;">
                                <p class="text-muted small mt-1">Current Image</p>
                            </div>
                        <?php endif; ?>

                        <input type="file"
                            class="form-control"
                            id="profile_image"
                            name="profile_image"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave blank to keep the current image.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/member/index.php" class="btn btn-secondary">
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
    document.getElementById("profile_image").addEventListener("change", function(e) {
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