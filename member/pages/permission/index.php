<?php
// FILE: member/pages/permission/index.php (Form Pengajuan Izin)

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../helpers/functions.php';

$member_id = $_SESSION['member_id'] ?? 1; 

$page_title = 'Submit Permission Request';
include __DIR__ . '/../../../includes/member_header.php';

$message = '';
$message_class = '';
if (isset($_GET['success'])) {
    $message = sanitize($_GET['success']);
    $message_class = 'alert-success';
} elseif (isset($_GET['error'])) {
    $message = sanitize($_GET['error']);
    $message_class = 'alert-danger';
}
?>

<div class="page-heading">
    <h3>Submit Permission Request</h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            
            <?php if ($message): ?>
            <div class="alert <?= $message_class ?>"><?= $message ?></div>
            <?php endif; ?>

            <form id="permissionForm" method="POST" action="submitPermission.php" enctype="multipart/form-data">
                
                <input type="hidden" name="member_id" value="<?= $member_id ?>">

                <div class="row">
                    <div class="col-md-7">
                        
                        <div class="mb-3">
                            <label for="permission_date" class="form-label">Date of Permission <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="permission_date" name="permission_date" required>
                        </div>

                        <div class="mb-3">
                            <label for="permission_type" class="form-label">Permission Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="permission_type" name="permission_type" required>
                                <option value="">Select Type</option>
                                <option value="Sick">Sick</option>
                                <option value="Permission">Permission</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="permission_reason" class="form-label">Reason <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="permission_reason" name="permission_reason" rows="4" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="permission_proof" class="form-label">Proof Document (PDF/Image) <span class="text-danger">*</span></label>
                            <input class="form-control" type="file" id="permission_proof" name="permission_proof" accept=".jpg,.jpeg,.png,.pdf" required>
                            <small class="text-muted">Max file size 2MB. Accepts JPG, PNG, PDF.</small>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-md">
                                <i class="bi bi-send"></i> Submit Request
                            </button>
                        </div>
                    </div>
                    
                    <div class="col-md-5 text-center">
                        <h6 class="mt-2">Proof Preview</h6>
                        <div class="border rounded p-3 d-flex align-items-center justify-content-center bg-light" style="min-height: 250px;">
                            <img id="proof-img-preview" src="" class="img-fluid rounded" style="display:none; max-height: 230px;">
                            
                            <iframe id="proof-pdf-preview" style="display:none; width: 100%; height: 500px; border: none;"></iframe>
                            
                            <i id="proof-icon" class="bi bi-file-earmark-text text-muted" style="font-size: 3rem;"></i>
                        </div>
                        <p id="proof-filename" class="mt-2 text-truncate text-muted">No file selected.</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    document.getElementById('permission_proof').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewImg = document.getElementById('proof-img-preview');
        const previewPdf = document.getElementById('proof-pdf-preview'); // New
        const fileIcon = document.getElementById('proof-icon');
        const filenameText = document.getElementById('proof-filename');

        // Reset all preview elements
        previewImg.style.display = 'none';
        previewPdf.style.display = 'none';
        fileIcon.style.display = 'block';
        fileIcon.className = 'bi bi-file-earmark-text text-muted';
        filenameText.textContent = 'No file selected.';

        if (file) {
            filenameText.textContent = file.name;
            const fileType = file.type;
            const reader = new FileReader();

            if (fileType.startsWith('image/')) {
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'block';
                    fileIcon.style.display = 'none';
                };
                reader.readAsDataURL(file);
            } else if (fileType === 'application/pdf') {
                reader.onload = function(e) {
                    // Set PDF data URL ke iframe
                    previewPdf.src = e.target.result;
                    previewPdf.style.display = 'block';
                    fileIcon.style.display = 'none';
                };
                reader.readAsDataURL(file);
                
            } else {
                // Tipe file lain
                fileIcon.className = 'bi bi-file-earmark-text text-muted';
            }
        }
    });
</script>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>