<?php
/**
 * FILE: admin/pages/berita/edit.php
 * FUNGSI: Halaman form untuk mengedit berita
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BeritaController.php';

$page_title = 'Edit Berita';
$controller = new BeritaController();

// Get berita ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get berita data
$berita = $controller->getById($id);

if (!$berita) {
    setFlashMessage('danger', 'Data Berita tidak ditemukan!');
    redirect('admin/pages/berita/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Berita</h3>
                <p class="text-subtitle text-muted">Edit konten berita</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/berita/index.php">Berita</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Berita</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Berita <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="title" 
                                       name="title" 
                                       value="<?php echo htmlspecialchars($berita['title']); ?>"
                                       required
                                       placeholder="Masukkan judul berita">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="publish_date" class="form-label">Tanggal Publish <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="publish_date" 
                                       name="publish_date" 
                                       value="<?php echo htmlspecialchars($berita['publish_date']); ?>"
                                       required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="content" class="form-label">Isi Berita</label>
                        <textarea class="form-control" id="content" name="content" rows="3" value="<?php $berita['content'];?>"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Gambar Utama</label>
                        
                        <?php if ($berita['image_name']): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'berita/' . $berita['image_name']; ?>" 
                                 alt="Current Photo" 
                                 class="img-thumbnail"
                                 style="max-width: 200px;">
                            <p class="text-muted small mt-1">Gambar saat ini</p>
                        </div>
                        <?php endif; ?>
                        
                        <input type="file" 
                               class="form-control" 
                               id="image_name" 
                               name="image_name" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dibuat oleh</label>
                        <input type="text" class="form-control" 
                        value="<?php echo htmlspecialchars(isset($berita['created_by_name']) ? $berita['created_by_name'] : 'User ID: ' . $berita['created_by']); ?>">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/berita/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Berita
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
    document.getElementById("image_name").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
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
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>