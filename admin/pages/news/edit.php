<?php
/**
 * FILE: admin/pages/news/edit.php
 * FUNGSI: Halaman form untuk mengedit news
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BeritaController.php';

$page_title = 'Edit News';
$controller = new BeritaController();

// Get News ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get news data
$news = $controller->getById($id);

if (!$news) {
    setFlashMessage('danger', 'Data News tidak ditemukan!');
    redirect('admin/pages/news/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit News</h3>
                <p class="text-subtitle text-muted">Edit konten News</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/news/index.php">News</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit News</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">News Title <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="title" 
                                       name="title" 
                                       value="<?php echo htmlspecialchars($news->title); ?>"
                                       required
                                       placeholder="Masukkan judul berita">
                            </div>
                        </div>
                    
                    </div>

                    <div class="form-group mb-3">
                        <label for="content" class="form-label">Isi News</label>
                        <textarea class="form-control" id="content" name="content" rows="3"><?php echo htmlspecialchars($news->content);?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Gambar Utama</label>
                        
                        <?php if ($news->image_name): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'news/' . $news->image_name; ?>" 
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

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/news/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update News
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
$additional_js = '
<script src="../../../assets/mazer/extensions/summernote/summernote-lite.min.js"></script>
<script src="../../../assets/mazer/static/js/pages/summernote.js"></script>

<script>
    // Inisialisasi Summernote Theme Mazer
    $(document).ready(function() {
        $("#content").summernote({
            tabsize: 2,
            height: 300,
            
            // Konfigurasi Toolbar Standar Mazer
            toolbar: [
                ["style", ["style"]],
                ["font", ["bold", "underline", "clear"]],
                ["color", ["color"]],
                ["para", ["ul", "ol", "paragraph"]],
                ["table", ["table"]],
                ["insert", ["link", "picture"]],
                ["view", ["fullscreen", "codeview", "help"]]
            ]
        });
    });
    // Preview image before upload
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