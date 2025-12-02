<?php
/**
 * FILE: admin/pages/galery/edit.php
 * FUNGSI: Halaman form untuk mengedit galery
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/GaleryController.php';

$page_title = 'Edit Galery';
$controller = new GaleryController();

// Get galery ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get galery data
$galery = $controller->getById($id);

if (!$galery) {
    setFlashMessage('danger', 'Data galery tidak ditemukan!');
    redirect('admin/pages/galery/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Galery</h3>
                <p class="text-subtitle text-muted">Edit data galery</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/galery/index.php">Galery</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Galery</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Nama Galery <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="title" 
                                       name="title" 
                                       value="<?php echo htmlspecialchars($galery['title']); ?>"
                                       required
                                       placeholder="Masukkan nama galery">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="upload_date" class="form-label">Tanggal Posting <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="upload_date" 
                                       name="upload_date" 
                                       value="<?php echo htmlspecialchars($galery['upload_date']); ?>"
                                       required
                                       placeholder="Masukkan tanggal Rilis galery">
                            </div>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label for="media_type" class="form-label">Gambar</label>
                        
                        <?php if ($galery['media_type']): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'galery/' . $galery['media_type']; ?>" 
                                 alt="Current Photo" 
                                 class="img-thumbnail"
                                 style="max-width: 200px;">
                            <p class="text-muted small mt-1">Gambar saat ini</p>
                        </div>
                        <?php endif; ?>
                        
                        <input type="file" 
                               class="form-control" 
                               id="media_type" 
                               name="media_type" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                    </div>

                    <div class="mb-3">
                                <label for="media_name" class="form-label">Tema Galery <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="media_name" 
                                       name="media_name" 
                                       value="<?php echo htmlspecialchars($galery['title']); ?>"
                                       required
                                       placeholder="Masukkan tema galery">
                            </div>

                    <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control" 
                                id="description" 
                                name="description" 
                                rows="5" 
                                required
                                placeholder="Tuliskan description singkat product"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/galery/index.php" class="btn btn-secondary">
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
$additional_js = '
<script>
    // Preview image before upload
    document.getElementById("media_type").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            // Check file size (2MB)
            if (file.size > 2097152) {
                alert("Ukuran file terlalu besar! Maksimal 2MB");
                e.target.value = "";
                return;
            }
            
            // Check file type
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Format file tidak valid! Gunakan JPG, JPEG, atau PNG");
                e.target.value = "";
                return;
            }
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>