<?php
/**
 * FILE: admin/pages/staff/create.php
 * FUNGSI: Halaman form untuk menambah staff baru
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProductsController.php';

$page_title = 'Tambah Products';
$controller = new ProductsController();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tambah Product</h3>
                <p class="text-subtitle text-muted">Tambah data product baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/products/index.php">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Tambah Products</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Nama Product <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="product_name" 
                                       name="product_name" 
                                       required
                                       placeholder="Masukkan nama product">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="release_date" class="form-label">Rilis <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="release-date" 
                                       name="release_date" 
                                       required
                                       placeholder="Masukkan tanggal rilis">
                            </div>
                        </div>

                    </div>


                    <div class="mb-3">
                        <label for="image_name" class="form-label">Gambar Product</label>
                        <input type="file" 
                               class="form-control" 
                               id="image_name" 
                               name="image_name" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="product_link" class="form-label">Link Eksternal (URL)</label>
                        <input type="url" class="form-control" id="product_link" name="product_link" 
                            placeholder="https://contoh.com/produk">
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
                        <a href="<?php echo ADMIN_URL; ?>pages/products/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Data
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