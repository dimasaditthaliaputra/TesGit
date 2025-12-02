<?php
/**
 * FILE: admin/pages/staff/create.php
 * FUNGSI: Halaman form untuk menambah staff baru
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberController.php';

$page_title = 'Tambah Member';
$controller = new MemberController();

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
                <h3>Tambah Member</h3>
                <p class="text-subtitle text-muted">Tambah data member baru</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/member/index.php">Member</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Form Tambah Member</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Member <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="name" 
                                       name="name" 
                                       required
                                       placeholder="Masukkan nama member">
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Status Member <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="status" 
                                       name="status" 
                                       required
                                       placeholder="Masukkan status member">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Member <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="email" 
                                       name="email" 
                                       required
                                       placeholder="Masukkan email member">
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Nomor Telepon Member <span class="text-danger">*</span></label>
                                <input type="number" 
                                       class="form-control" 
                                       id="phone" 
                                       name="phone" 
                                       required
                                       placeholder="Masukkan nomor member">
                            </div>
                        </div>
                            <div class="mb-3">
                                <label for="status" class="form-label">Status Member <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control" 
                                       id="status" 
                                       name="status" 
                                       required
                                       placeholder="Masukkan status member">
                            </div>
                            <div class="mb-3">
                                <label for="join_date" class="form-label">Tanggal Bergabung Member <span class="text-danger">*</span></label>
                                <input type="date" 
                                       class="form-control" 
                                       id="join-date" 
                                       name="join_date">
                            </div>

                    </div>
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Gambar Member</label>
                        <input type="file" 
                               class="form-control" 
                               id="profile_image" 
                               name="profile_image" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/member/index.php" class="btn btn-secondary">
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
    document.getElementById("profile_image").addEventListener("change", function(e) {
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