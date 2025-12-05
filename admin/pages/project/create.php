<?php
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProjectController.php';

$page_title = 'Tambah Project';
$controller = new ProjectController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create(); // Handle POST dan redirect
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tambah Project</h3>
                <p class="text-subtitle text-muted">Tambah data project / portfolio baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/project/index.php">Project</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Form Tambah Project</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_title" class="form-label">Judul Project <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="project_title" name="project_title" required placeholder="Contoh: VIAT-MAP">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Kategori</label>
                                <input type="text" class="form-control" id="category" name="category" placeholder="Contoh: Mobile App, Research">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="end_date" name="end_date">
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="is_present" name="is_present" value="1">
                                <label class="form-check-label" for="is_present">
                                    Masih Berlangsung (Present)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gambar_project" class="form-label">Gambar Project</label>
                        <input type="file" class="form-control" id="gambar_project" name="gambar_project" accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Deskripsi Singkat <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="short_description" name="short_description" rows="5" required placeholder="Deskripsi tentang project..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/project/index.php" class="btn btn-secondary">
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
// Skrip JS untuk validasi file dan toggle end_date
$additional_js = '
<script>
    // Validasi file (ukuran dan tipe)
    document.getElementById("gambar_project").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            // Cek ukuran (2MB = 2097152 bytes)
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

    // Toggle End Date if Is Present is checked
    const isPresentCheckbox = document.getElementById("is_present");
    const endDateInput = document.getElementById("end_date");

    isPresentCheckbox.addEventListener("change", function() {
        if (this.checked) {
            endDateInput.value = "";
            endDateInput.disabled = true;
        } else {
            endDateInput.disabled = false;
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>