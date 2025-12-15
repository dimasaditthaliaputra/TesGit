<?php
// FILE: member/pages/permission/index.php

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../helpers/functions.php';

$member_id = $_SESSION['member_id'] ?? null; 

if (!$member_id) {
   redirect('member/pages/auth/login.php'); 
   exit();
}

$page_title = 'Submit Permission';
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

<style>
    /* --- Modern Variables --- */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap');

    :root {
        --primary-color: #0046ff;
        --primary-hover: #001bb7;
        --text-main: #1f2937;
        --text-muted: #9ca3af;
        --input-bg: #f9fafb;
        --border-color: #e5e7eb;
        --radius-card: 20px;
        --radius-input: 12px;
        --shadow-card: 0 10px 40px -10px rgba(0,0,0,0.08);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: #f3f4f6;
    }

    h3, h5, label {
        font-family: 'Poppins', sans-serif;
        color: var(--text-main);
    }

    /* --- Animations --- */
    @keyframes slideUpFade {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-enter {
        animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* --- Card Styling --- */
    .modern-card {
        background: #ffffff;
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-card);
        border: none;
        overflow: hidden;
    }

    /* --- Form Elements --- */
    .form-label {
        font-weight: 500;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        background-color: var(--input-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-input);
        padding: 0.8rem 1rem;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-control:focus, .form-select:focus {
        background-color: #fff;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(67, 94, 190, 0.1);
    }

    textarea.form-control { resize: none; }

    /* --- Custom Upload Dropzone --- */
    .upload-zone-wrapper {
        width: 100%;
        position: relative;
        /* Default Medium Size for Images */
        height: 350px; 
        transition: height 0.4s ease, border-color 0.3s ease;
    }

    /* CSS Class triggered via JS for PDFs */
    .upload-zone-wrapper.pdf-view {
        height: 600px; /* Taller size for PDF readability */
    }

    .upload-label {
        width: 100%;
        height: 100%;
        border: 2px dashed #cbd5e1;
        border-radius: var(--radius-card);
        background-color: #f8fafc;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .upload-label:hover {
        border-color: var(--primary-color);
        background-color: #eff6ff;
    }

    .upload-content {
        text-align: center;
        padding: 2rem;
        transition: opacity 0.3s;
    }

    .upload-icon {
        font-size: 3rem;
        color: var(--text-muted);
        margin-bottom: 1rem;
        transition: transform 0.3s;
    }

    .upload-label:hover .upload-icon {
        transform: scale(1.1);
        color: var(--primary-color);
    }

    /* --- Previews --- */
    #proof-img-preview {
        width: 100%;
        height: 100%;
        object-fit: contain; 
        object-position: center;
        position: absolute;
        top: 0; left: 0;
        padding: 15px;
        display: none;
        z-index: 10;
        background: #fff;
    }

    #proof-pdf-frame {
        width: 100%;
        height: 100%;
        position: absolute;
        top: 0; left: 0;
        display: none;
        z-index: 10;
        border: none;
    }

    /* Submit Button */
    .btn-submit {
        background-color: var(--primary-color);
        border: none;
        padding: 12px 24px;
        border-radius: var(--radius-input);
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: transform 0.2s, background-color 0.2s;
    }

    .btn-submit:hover {
        background-color: var(--primary-hover);
        transform: translateY(-2px);
    }

    .text-primary { color: var(--primary-color) !important; }
</style>

<div class="page-heading mb-4 animate-enter">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold m-0">Permission Request</h3>
            <p class="text-muted small m-0 mt-1">Submit your sick leave or permission form.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-md-end mb-0 bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Permission</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<section class="section animate-enter mb-4" style="animation-delay: 0.1s;">
    <div class="modern-card border p-4 p-md-5">
        
        <?php if ($message): ?>
            <div class="alert <?= $message_class ?> d-flex align-items-center border-0 shadow-sm mb-4 rounded-3">
                <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                <div><?= $message ?></div>
            </div>
        <?php endif; ?>

        <form id="permissionForm" method="POST" action="submitPermission.php" enctype="multipart/form-data">
            <input type="hidden" name="member_id" value="<?= $member_id ?>">

            <div class="row g-5">
                <div class="col-lg-6">
                    <h5 class="mb-4 fw-bold text-primary">Form Details</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="permission_date" class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="permission_date" name="permission_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="permission_type" class="form-label">Type <span class="text-danger">*</span></label>
                                <select class="form-select" id="permission_type" name="permission_type" required>
                                    <option value="" selected disabled>Select...</option>
                                    <option value="Sick">Sick (Sakit)</option>
                                    <option value="Permission">Permission (Izin)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="permission_reason" class="form-label">Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="permission_reason" name="permission_reason" rows="5" placeholder="Please describe the reason specifically..." required></textarea>
                    </div>

                    <div class="d-none d-lg-block pt-2">
                        <button type="submit" class="btn btn-submit btn-primary w-100 shadow-sm">
                            <i class="bi bi-send-fill me-2"></i> Submit Request
                        </button>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <h5 class="mb-4 fw-bold text-primary">Supporting Document</h5>
                    
                    <div class="upload-zone-wrapper" id="zone-wrapper">
                        <input type="file" id="permission_proof" name="permission_proof" accept=".jpg,.jpeg,.png,.pdf" required hidden>
                        
                        <label for="permission_proof" class="upload-label" id="drop-zone">
                            <div class="upload-content" id="upload-placeholder">
                                <i class="bi bi-cloud-arrow-up upload-icon"></i>
                                <h6 class="fw-bold mb-1">Click to Upload Proof</h6>
                                <p class="text-muted small mb-0">PDF or Image (Max 1MB)</p>
                            </div>

                            <img id="proof-img-preview" src="" alt="Preview">
                            <iframe id="proof-pdf-frame"></iframe>

                            <div id="file-info-bar" class="position-absolute bottom-0 start-0 w-100 bg-white p-2 border-top text-center shadow-sm" style="display: none; z-index: 20;">
                                <span id="filename-display" class="small fw-bold text-dark text-truncate d-block"></span>
                                <span class="badge bg-light text-primary border mt-1 cursor-pointer">Change File</span>
                            </div>
                        </label>

                        <div id="file-error" class="text-danger small mt-2 fw-semibold text-center" style="display: none;"></div>
                    </div>

                    <div class="d-block d-lg-none mt-4">
                        <button type="submit" class="btn btn-submit btn-primary w-100 shadow-sm">
                            <i class="bi bi-send-fill me-2"></i> Submit Request
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php ob_start(); ?>

<script>
    var audio = new Audio("<?php echo ADMIN_URL; ?>assets/audio/success.mp3");

    $(document).ready(function() {
        // 4. Menampilkan notifikasi dari flash message
        const flashData = $('#flash-data');
        if (flashData.length) {
            const type = flashData.data('type');
            const message = flashData.data('message');

            let iconType = 'info';
            let titleText = 'Notification';

            if (type === 'success') {
                iconType = 'success';
                titleText = 'Success!';
            } else if (type === 'danger') {
                iconType = 'error';
                titleText = 'Gagal!';
            } else if (type === 'warning') {
                iconType = 'warning';
                titleText = 'Peringatan!';
            }

            // Buat objek audio
            const playPromise = audio.play();

            if (playPromise !== undefined) {
                playPromise.then(_ => {}).catch(error => {
                    console.warn(`Audio blocked by browser (Type: ${type}).`, error);
                });
            }
            Swal.fire({
                icon: iconType,
                title: titleText,
                text: message,
                showConfirmButton: false,
                timer: 2000
            });
        }
    });
    
    const fileInput = document.getElementById('permission_proof');
    const placeholder = document.getElementById('upload-placeholder');
    const imgPreview = document.getElementById('proof-img-preview');
    const pdfFrame = document.getElementById('proof-pdf-frame');
    const infoBar = document.getElementById('file-info-bar');
    const filenameDisplay = document.getElementById('filename-display');
    const errorDisplay = document.getElementById('file-error');
    const dropZone = document.getElementById('drop-zone');
    const zoneWrapper = document.getElementById('zone-wrapper'); // Grab wrapper to change size

    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        
        // 1MB Limit Calculation
        const maxSize = 1 * 1024 * 1024; 

        // Reset UI State
        imgPreview.style.display = 'none';
        pdfFrame.style.display = 'none';
        infoBar.style.display = 'none';
        placeholder.style.opacity = '1'; 
        errorDisplay.style.display = 'none';
        dropZone.style.borderColor = '#cbd5e1';
        
        // Reset Wrapper to Default Medium Height
        zoneWrapper.classList.remove('pdf-view'); 

        if (file) {
            // 1. Validate Size (500KB)
            if (file.size > maxSize) {
                errorDisplay.textContent = "File is too large! Maximum size is 500KB.";
                errorDisplay.style.display = 'block';
                dropZone.style.borderColor = '#dc3545'; // Red border
                this.value = ''; // Clear input
                return;
            }

            // 2. Process Preview
            const reader = new FileReader();
            placeholder.style.opacity = '0'; // Hide placeholder
            infoBar.style.display = 'block';
            filenameDisplay.textContent = file.name;
            dropZone.style.borderColor = '#0046ff'; // Active Blue border

            if (file.type.startsWith('image/')) {
                // IMAGE: Keep medium size
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else if (file.type === 'application/pdf') {
                // PDF: Make container bigger
                zoneWrapper.classList.add('pdf-view'); // Adds the 600px height class
                
                reader.onload = function(e) {
                    pdfFrame.src = e.target.result;
                    pdfFrame.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                // Fallback for valid but non-previewable files
                placeholder.style.opacity = '1';
                placeholder.innerHTML = `<i class="bi bi-file-earmark-check text-success" style="font-size: 3rem;"></i><h6 class="mt-2 text-dark">File Selected</h6>`;
            }
        }
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/member_footer.php';
?>