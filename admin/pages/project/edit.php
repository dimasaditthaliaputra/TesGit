<?php
/**
 * FILE: admin/pages/project/edit.php
 * FUNGSI: Halaman form untuk mengedit project
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProjectController.php';

$page_title = 'Edit Project';
$controller = new ProjectController();

// Get ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id); // Ini akan mengarahkan (redirect) ke index.php setelah selesai
}

// Get data
$project = $controller->getById($id);

if (!$project) {
    setFlashMessage('danger', 'Data Project tidak ditemukan!');
    redirect('admin/pages/project/index.php');
}

// Format tanggal agar sesuai input date HTML (YYYY-MM-DD)
$start_date_val = date('Y-m-d', strtotime($project['start_date']));
$end_date_val = ($project['end_date']) ? date('Y-m-d', strtotime($project['end_date'])) : '';

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Project</h3>
                <p class="text-subtitle text-muted">Edit data project</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/project/index.php">Project</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Edit Project</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data"> 
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_title" class="form-label">Judul Project <span class="text-danger">*</span></label>
                                <input type="text" 
                                             class="form-control" 
                                             id="project_title" 
                                             name="project_title" 
                                             value="<?php echo htmlspecialchars($project['project_title']); ?>"
                                             required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Kategori</label>
                                <input type="text" 
                                             class="form-control" 
                                             id="category" 
                                             name="category" 
                                             value="<?php echo htmlspecialchars($project['category']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required value="<?php echo $start_date_val; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date_val; ?>" <?php echo ($project['is_present'] == 1) ? 'disabled' : ''; ?>>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="is_present" name="is_present" value="1" <?php echo ($project['is_present'] == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_present">
                                    Masih Berlangsung (Present)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="gambar_project" class="form-label">Gambar Project</label>
                        
                        <?php if (!empty($project['gambar_project'])): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'project/' . $project['gambar_project']; ?>" 
                                 alt="Current Image" 
                                 class="img-thumbnail"
                                 style="max-width: 200px;">
                            <p class="text-muted small mt-1">Gambar saat ini</p>
                        </div>
                        <?php endif; ?>
                        
                        <input type="file" class="form-control" id="gambar_project" name="gambar_project" accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Deskripsi Singkat <span class="text-danger">*</span></label>
                        <textarea class="form-control" 
                                     id="short_description" 
                                     name="short_description" 
                                     rows="5" 
                                     required><?php echo htmlspecialchars($project['short_description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/project/index.php" class="btn btn-secondary">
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
// Skrip JS untuk validasi file dan toggle end_date
$additional_js = '
<script>
    // Preview image / Validasi file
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

    // Toggle End Date
    const isPresentCheckbox = document.getElementById("is_present");
    const endDateInput = document.getElementById("end_date");

    isPresentCheckbox.addEventListener("change", function() {
        if (this.checked) {
            endDateInput.value = "";
            endDateInput.disabled = true;
        } else {
            endDateInput.disabled = false;
            // Restore original value on uncheck if needed, but keeping it empty is safer for user input flow
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>