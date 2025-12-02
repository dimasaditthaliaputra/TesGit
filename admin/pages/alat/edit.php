<?php
/**
 * FILE: admin/pages/staff/edit.php
 * FUNGSI: Halaman form untuk mengedit staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AlatController.php';

$page_title = 'Edit Hardware';
$controller = new AlatController();

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get staff data
$hardware = $controller->getById($id);

if (!$hardware) {
    setFlashMessage('danger', 'Data Hardware tidak ditemukan!');
    redirect('admin/pages/hardware/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Hardware</h3>
                <p class="text-subtitle text-muted">Edit data hardware</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/hardware/index.php">Hardware</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Hardware</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="equipment_name" class="form-label">Nama Hardware <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="equipment_name" 
                                       name="equipment_name" 
                                       value="<?php echo htmlspecialchars($hardware['equipment_name']); ?>"
                                       required
                                       placeholder="Masukkan nama hardware">
                            </div>
                            <div class="mb-3">
                                <label for="manufacture_year" class="form-label">Tahun Pembuatan</label>
                                <input type="number" class="form-control" id="manufacture_year" name="manufacture_year" value="<?php echo htmlspecialchars($hardware['manufacture_year']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                            <label for="condition" class="form-label">Kondisi</label>
                            <select class="form-select" id="condition" name="condition">
                                <?php 
                                $conditions = ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Dalam Perbaikan'];
                                foreach($conditions as $cond) {
                                    $selected = ($hardware['condition'] == $cond) ? 'selected' : '';
                                    echo "<option value='$cond' $selected>$cond</option>";
                                }
                                ?>
                            </select>
                        </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Gambar Hardware</label>
                        
                        <?php if ($hardware['image_name']): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'hardware/' . $hardware['image_name']; ?>" 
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
                        <label for="description" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                  id="description" 
                                  name="description" 
                                  rows="5" 
                                  required
                                  placeholder="Tuliskan description singkat shardware"><?php echo htmlspecialchars($hardware['description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/hardware/index.php" class="btn btn-secondary">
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