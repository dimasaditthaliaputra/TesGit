<?php
/**
 * FILE: admin/pages/products/edit.php
 * FUNGSI: Halaman form untuk mengedit products
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProductsController.php';

$page_title = 'Edit Products';
$controller = new ProductsController();

// Get products ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get products data
$products = $controller->getById($id);

if (!$products) {
    setFlashMessage('danger', 'Data products tidak ditemukan!');
    redirect('admin/pages/products/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Produk</h3>
                <p class="text-subtitle text-muted">Edit data products</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/products/index.php">Products</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Products</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="product_name" class="form-label">Nama Products <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="product_name" 
                                       name="product_name" 
                                       value="<?php echo htmlspecialchars($products['product_name']); ?>"
                                       required
                                       placeholder="Masukkan nama products">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="release_date" class="form-label">Tanggal Rilis <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="release_date" 
                                       name="release_date" 
                                       value="<?php echo htmlspecialchars($products['release_date']); ?>"
                                       required
                                       placeholder="Masukkan tanggal Rilis products">
                            </div>
                        </div>

                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Gambar Product</label>
                        
                        <?php if ($products['image_name']): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'products/' . $products['image_name']; ?>" 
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
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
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