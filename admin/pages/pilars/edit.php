<?php

/**
 * FILE: admin/pages/staff/edit.php
 * FUNGSI: Halaman form untuk mengedit staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PillarsController.php';

$page_title = 'Edit Pillars';
$controller = new PillarsController();

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get staff data
$pillars = $controller->getById($id);

if (!$pillars) {
    setFlashMessage('danger', 'Data Pillars tidak ditemukan!');
    redirect('admin/pages/pilars/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Pillars</h3>
                <p class="text-subtitle text-muted">Edit data pillars</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/pilars/index.php">Pillars</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Form Edit Pillars</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Nama Pillars <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="title"
                            name="title"
                            value="<?php echo htmlspecialchars($pillars['title']); ?>"
                            required
                            placeholder="Masukkan nama pillars">
                    </div>

                    <div class="mb-3">
                        <label for="icon_image" class="form-label">Gambar Pillars</label>

                        <div id="image-preview-container" class="mb-2">
                            <?php if ($pillars['icon_image'] && file_exists(UPLOAD_DIR . 'pillars/' . $pillars['icon_image'])): ?>
                                <img src="<?php echo UPLOAD_URL . 'pillars/' . $pillars['icon_image']; ?>"
                                    alt="Current Photo"
                                    class="img-thumbnail"
                                    id="img-preview"
                                    style="max-width: 200px;">
                                <p class="text-muted small mt-1" id="img-caption">Gambar saat ini</p>
                            <?php endif; ?>
                        </div>

                        <input type="file"
                            class="form-control"
                            id="icon_image"
                            name="icon_image"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            id="description"
                            name="description"
                            rows="5"
                            required
                            placeholder="Tuliskan description singkat pillars"><?php echo htmlspecialchars($pillars['description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/pilars/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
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
            if (file.size > 2097152) {
                alert("Ukuran file terlalu besar! Maksimal 2MB");
                e.target.value = "";
                return;
            }
        
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Format file tidak valid! Gunakan JPG, JPEG, atau PNG");
                e.target.value = "";
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.getElementById('image-preview-container');
                let img = document.getElementById('img-preview');
                let caption = document.getElementById('img-caption');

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
                caption.innerText = 'Preview Gambar Baru';
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>
