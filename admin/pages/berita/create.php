<?php
/**
 * FILE: admin/pages/berita/create.php
 * FUNGSI: Halaman form untuk menambah berita baru
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BeritaController.php';

$page_title = 'Tambah Berita';
$controller = new BeritaController();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

include __DIR__ . '/../../../includes/admin_header.php';
?>
<link rel="stylesheet" href="../../../assets/mazer/extensions/summernote/summernote-lite.css">
<link rel="stylesheet" crossorigin href="../../../assets/mazer/compiled/css/form-editor-summernote.css">
<link rel="stylesheet" crossorigin href="../../../assets/mazer/compiled/css/app.css">
<link rel="stylesheet" crossorigin href="../../../assets/mazer/compiled/css/app-dark.css">

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tambah Berita</h3>
                <p class="text-subtitle text-muted">Posting berita atau pengumuman baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/berita/index.php">Berita</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Tambah Berita</h5>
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
                                       required
                                       placeholder="Masukkan judul berita">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="publish_date" class="form-label">Publish <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="publish_date" 
                                       name="publish_date" 
                                       required
                                       placeholder="Masukkan tanggal publish">
                            </div>
                        </div>

                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_publish" name="is_publish" value="1" checked>
                            <label class="form-check-label" for="is_publish">Publikasikan Berita Ini?</label>
                            <div class="form-text">Jika dimatikan, berita akan tersimpan sebagai Draft.</div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="content" class="form-label">Isi Berita</label>
                        <textarea class="form-control" id="content" name="content" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Gambar Utama</label>
                        <input type="file" 
                               class="form-control"
                               id="image_name" 
                               name="image_name" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/berita/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Posting Berita
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
$additional_js = '
<script src="../../../assets/mazer/extensions/jquery/jquery.min.js"></script>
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