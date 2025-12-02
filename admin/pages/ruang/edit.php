<?php
/**
 * FILE: admin/pages/staff/edit.php
 * FUNGSI: Halaman form untuk mengedit staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RuanganController.php';

$page_title = 'Edit Ruang';
$controller = new RuanganController();

// Get staff ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get staff data
$ruang = $controller->getById($id);

if (!$ruang) {
    setFlashMessage('danger', 'Data Ruang tidak ditemukan!');
    redirect('admin/pages/ruang/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Ruang</h3>
                <p class="text-subtitle text-muted">Edit data ruang</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/ruang/index.php">Ruang</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Ruang</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="room_name" class="form-label">Nama Ruang <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="room_name" 
                                       name="room_name" 
                                       value="<?php echo htmlspecialchars($ruang['room_name']); ?>"
                                       required
                                       placeholder="Masukkan nama ruang">
                            </div>

                            <div class="mb-3">
                                <label for="location" class="form-label">Lokasi <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="location" 
                                       name="location" 
                                       value="<?php echo htmlspecialchars($ruang['location']); ?>"
                                       required
                                       placeholder="Masukkan Lokasi">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                                <label for="capacity" class="form-label">Kapasitas <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control" 
                                       id="capacity" 
                                       name="capacity" 
                                       value="<?php echo htmlspecialchars($ruang['capacity']); ?>"
                                       required
                                       placeholder="Masukkan Kapasitas">
                            </div>

                            <div class="mb-3">
                                <label for="is_accessible" class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select" id="is_accessible" name="is_accessible" required>
                                    <option value="Tersedia" <?php echo ($ruang['is_accessible'] == 'Tersedia') ? 'selected' : ''; ?>>
                                        Tersedia
                                    </option>
                                    <option value="Perbaikan" <?php echo ($ruang['is_accessible'] == 'Perbaikan') ? 'selected' : ''; ?>>
                                        Perbaikan
                                    </option>
                                    <option value="Tidak Tersedia" <?php echo ($ruang['is_accessible'] == 'Tidak Tersedia') ? 'selected' : ''; ?>>
                                        Tidak Tersedia
                                    </option>
                                </select>
                            </div>

                    <div class="mb-3">
                        <label for="image_room" class="form-label">Gambar Hardware</label>
                        
                        <?php if ($ruang['image_room']): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'ruang/' . $ruang['image_room']; ?>" 
                                 alt="Current Photo" 
                                 class="img-thumbnail"
                                 style="max-width: 200px;">
                            <p class="text-muted small mt-1">Gambar saat ini</p>
                        </div>
                        <?php endif; ?>
                        
                        <input type="file" 
                               class="form-control" 
                               id="image_room" 
                               name="image_room" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/ruang/index.php" class="btn btn-secondary">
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
    document.getElementById("image_room").addEventListener("change", function(e) {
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