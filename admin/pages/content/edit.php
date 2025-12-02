<?php
/**
 * FILE: admin/pages/content/edit.php
 * FUNGSI: Halaman form untuk mengedit content
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContentController.php';

$page_title = 'Edit Content';
$controller = new ContentController();

// Get content ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get content data
$content = $controller->getById($id);

if (!$content) {
    setFlashMessage('danger', 'Data content tidak ditemukan!');
    redirect('admin/pages/content/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Content</h3>
                <p class="text-subtitle text-muted">Edit data content</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/content/index.php">Content</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Content</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                            <div class="mb-3">
                                <label for="content_title" class="form-label">Judul Content <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="content_title" 
                                       name="content_title" 
                                       value="<?php echo htmlspecialchars($content['content_title']); ?>"
                                       required
                                       placeholder="Masukkan judul content">
                            </div>
                            <div class="mb-3">
                                <label for="content_key" class="form-label">Tema Content <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="content_key" 
                                       name="content_key" 
                                       value="<?php echo htmlspecialchars($content['content_title']); ?>"
                                       required
                                       placeholder="Masukkan tema content">
                            </div>
                            <div class="mb-3">
                                <label for="last_updated" class="form-label">Terakhir Update <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="last_updated" 
                                       name="last_updated" 
                                       value="<?php echo htmlspecialchars($content['last_updated']); ?>"
                                       required
                                       placeholder="Masukkan tanggal Rilis content">
                            </div>

                    </div>

                    <div class="mb-3">
                    <label for="content_description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea class="form-control" 
                                id="content_description" 
                                name="content_description" 
                                rows="5" 
                                required
                                placeholder="Tuliskan deskripsi content"></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/content/index.php" class="btn btn-secondary">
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
    document.getElementById("image_name").addEventListener("change", function(e) {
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