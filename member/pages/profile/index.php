<?php
/**
 * FILE: member/pages/profile/index.php
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/MemberProfileController.php';

$controller = new MemberProfileController();
$profile = $controller->index();

// Handle Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update();
    exit;
}

include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3>Profil Saya</h3>
</div>

<div class="page-content">
    <?php if ($msg = getFlashMessage()): ?>
        <div class="alert alert-<?= $msg['type'] ?>"><?= $msg['message'] ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <?php 
                            $img = $profile['profile_image'] ? UPLOAD_URL . 'profiles/' . $profile['profile_image'] : 'https://ui-avatars.com/api/?name='.urlencode($profile['name']).'&background=435ebe&color=fff&size=128';
                        ?>
                        <img src="<?= $img ?>" class="rounded-circle img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <h5 class="card-title"><?= htmlspecialchars($profile['name']) ?></h5>
                    <p class="text-muted">Member Lab</p>
                    <hr>
                    <div class="text-start">
                        <small class="text-muted">Bergabung sejak</small>
                        <p class="fw-bold"><?= date('d F Y', strtotime($profile['join_date'])) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Informasi</h4>
                </div>
                <div class="card-body">
                    <form action="" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-group mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($profile['name']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($profile['email']) ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor HP/WA</label>
                                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($profile['phone']) ?>">
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label">Ganti Foto Profil</label>
                            <input type="file" name="profile_image" class="form-control">
                            <small class="text-muted">Format: JPG/PNG, Max 2MB. Biarkan kosong jika tidak ingin mengganti.</small>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>