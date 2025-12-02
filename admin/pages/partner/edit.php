<?php
/**
 * FILE: admin/pages/partner/edit.php
 * FUNGSI: Halaman form untuk mengedit partner
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PartnerController.php';

$page_title = 'Edit Partner';
$controller = new PartnerController();

// Get partner ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get partner data
$partner = $controller->getById($id);

if (!$partner) {
    setFlashMessage('danger', 'Data partner tidak ditemukan!');
    redirect('admin/pages/partner/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Partner</h3>
                <p class="text-subtitle text-muted">Edit data partner</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/partner/index.php">Partner</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Partner</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama_partner" class="form-label">Nama Partner <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="nama_partner" 
                                       name="nama_partner" 
                                       value="<?php echo htmlspecialchars($partner['nama_partner']); ?>"
                                       required
                                       placeholder="Masukkan nama partner">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="link_partner" class="form-label">URL <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="link_partner" 
                                       name="link_partner" 
                                       value="<?php echo htmlspecialchars($partner['link_partner']); ?>"
                                       required
                                       placeholder="Contoh: Kepala Lab, Dosen, Peneliti">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="logo_partner" class="form-label">Foto Partner <span class="text-danger">*</span></label>
                        
                        <?php if ($partner['logo_partner']): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'partner/' . $partner['logo_partner']; ?>" 
                                 alt="Current Photo" 
                                 class="img-thumbnail"
                                 style="max-width: 200px;">
                            <p class="text-muted small mt-1">Foto saat ini</p>
                        </div>
                        <?php endif; ?>
                        
                        <input type="file" 
                               class="form-control" 
                               id="logo_partner" 
                               name="logo_partner" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/partner/index.php" class="btn btn-secondary">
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
    document.getElementById("logo_partner").addEventListener("change", function(e) {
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