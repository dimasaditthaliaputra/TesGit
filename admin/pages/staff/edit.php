<?php

/**
 * FILE: admin/pages/staff/edit.php
 * FUNGSI: Halaman form untuk mengedit staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/StaffController.php';

$page_title = 'Edit Staff';
$controller = new StaffController();

if (isset($_GET['action']) && $_GET['action'] == 'save_pilar') {
    $controller->saveStaffPilars();
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_sosmed' && isset($_GET['social_sosmed'])) {
    $controller->deleteSosmed($_GET['social_sosmed'], $_GET['id']);
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'add_sosmed') {
    $controller->addSosmed();
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_publication' && isset($_GET['publication_id'])) {
    $controller->deletePublication($_GET['publication_id'], $_GET['id']);
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'add_publication') {
    $controller->addPublication();
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_education' && isset($_GET['education_id'])) {
    $controller->deleteEducation($_GET['education_id'], $_GET['id']);
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'add_education') {
    $controller->addEducation();
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_course' && isset($_GET['course_id'])) {
    $controller->deleteCourse($_GET['course_id'], $_GET['id']);
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'add_course') {
    $controller->addCourse();
    exit;
}

if (isset($_GET['action']) && $_GET['action'] == 'delete_cert' && isset($_GET['cert_id'])) {
    $controller->deleteCertification($_GET['cert_id'], $_GET['id']);
    exit;
}
if (isset($_GET['action']) && $_GET['action'] == 'add_cert') {
    $controller->addCertification();
    exit;
}
// Handle Update Data Utama
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_GET['action'])) {
    $controller->update($_GET['id']);
}

// Get Data (Staff + Certifications)
$id = (int)$_GET['id'];
$data = $controller->getById($id);

if (!$data) {
    setFlashMessage('danger', 'Data tidak ditemukan!');
    redirect('admin/pages/staff/index.php');
}


$staff = $data['staff_data']; // Data Utama
$certifications = $data['certifications'];
$courses = $data['courses'];
$educations = $data['educations'];
$publications = $data['publications'];
$social_medias = $data['social_medias'];
$all_pilars = $data['all_pilars'];
$my_pilars = $data['my_pilars'];

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h3>Edit Staff: <?= htmlspecialchars($staff['name']) ?></h3>
            </div>
            <div class="col-12 col-md-6 text-end">
                <a href="<?= ADMIN_URL ?>pages/staff/index.php" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>

    <section class="section mt-4">
        <?php if ($flash = getFlashMessage()): ?>
            <div class="alert alert-<?= $flash['type'] ?>"><?= $flash['message'] ?></div>
        <?php endif; ?>

        <ul class="nav nav-tabs" id="staffTab" role="tablist">
            <li class="nav-item">
                <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button">Data Profil</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="cert-tab" data-bs-toggle="tab" data-bs-target="#cert" type="button">Sertifikasi</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="cours-tab" data-bs-toggle="tab" data-bs-target="#course" type="button">Course</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="education-tab" data-bs-toggle="tab" data-bs-target="#education" type="button">Education</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="publication-tab" data-bs-toggle="tab" data-bs-target="#publication" type="button">Publikasi</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="sosmed-tab" data-bs-toggle="tab" data-bs-target="#sosmed" type="button">Sosial Media</button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="pilar-tab" data-bs-toggle="tab" data-bs-target="#pilar" type="button">Pilar Keilmuan</button>
            </li>
        </ul>

        <div class="tab-content mt-3" id="staffTabContent">

            <div class="tab-pane fade show active" id="profile" role="tabpanel">
                <div class="card border">
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label>Nama</label>
                                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($staff['name']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>NIP</label>
                                        <input type="number" class="form-control" name="nip" value="<?= htmlspecialchars($staff['nip']) ?>">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label>Jabatan</label>
                                        <input type="text" class="form-control" name="jabatan" value="<?= htmlspecialchars($staff['position']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>NIDN</label>
                                        <input type="number" class="form-control" name="nidn" value="<?= htmlspecialchars($staff['nidn']) ?>">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label>Email</label>
                                    <input type="text" class="form-control" name="email" value="<?= htmlspecialchars($staff['email']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label for="bio" class="form-label">Bio <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="bio" name="bio" rows="5"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="profile_image" class="form-label">Profile Staff</label><?php if ($staff['profile_image']): ?>
                                        <div class="mb-2"><img src="<?php echo UPLOAD_URL . 'staff/' . $staff['profile_image']; ?>" alt="Current Photo" class="img-thumbnail" style="max-width: 200px;">
                                            <p class="text-muted small mt-1">Gambar saat ini</p>
                                        </div>
                                    <?php endif; ?>

                                    <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/jpeg,image/png,image/jpg">
                                    <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Update Profil</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="cert" role="tabpanel">
                <div class="card border">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Sertifikasi</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCertModal">
                            <i class="fas fa-plus"></i> Tambah Sertifikat
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Sertifikat</th>
                                        <th>Penerbit (Issuer)</th>
                                        <th>Tahun</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $certifications->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['certificate_name']) ?></td>
                                            <td><?= htmlspecialchars($row['issuer']) ?></td>
                                            <td><?= htmlspecialchars($row['year']) ?></td>
                                            <td>
                                                <a href="?id=<?= $staff['id'] ?>&action=delete_cert&cert_id=<?= $row['id'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus sertifikat ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    <?php if ($certifications->rowCount() == 0): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data sertifikasi.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="course" role="tabpanel">
                <div class="card border">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Course</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                            <i class="fas fa-plus"></i> Tambah Course
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Pembelaran</th>
                                        <th>Semester</th>
                                        <th>Action</th>
                                </thead>
                                <tbody>
                                    <?php while ($row = $courses->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['course_name']) ?></td>
                                            <td><?= htmlspecialchars($row['semester']) ?></td>
                                            <td>
                                                <a href="?id=<?= $staff['id'] ?>&action=delete_course&course_id=<?= $row['id'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus mata kuliah ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    <?php if ($courses->rowCount() == 0): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data mata kuliah.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="education" role="tabpanel">
                <div class="card border">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Pendidikan</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEducationModal">
                            <i class="fas fa-plus"></i> Tambah Pendidikan
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Degre</th>
                                        <th>Major</th>
                                        <th>Institution</th>
                                        <th>Year Start</th>
                                        <th>Year End</th>
                                </thead>
                                <tbody>
                                    <?php while ($row = $educations->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['degree']) ?></td>
                                            <td><?= htmlspecialchars($row['major']) ?></td>
                                            <td><?= htmlspecialchars($row['institution']) ?></td>
                                            <td><?= htmlspecialchars($row['year_start']) ?></td>
                                            <td><?= htmlspecialchars($row['year_end']) ?></td>
                                            <td>
                                                <a href="?id=<?= $staff['id'] ?>&action=delete_education&education_id=<?= $row['id'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus pendidikan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    <?php if ($educations->rowCount() == 0): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data pendidikan.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="publication" role="tabpanel">
                <div class="card border">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Publikasi</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addPublicationModal">
                            <i class="fas fa-plus"></i> Tambah Publikasi
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Judul</th>
                                        <th>Tahun</th>
                                        <th>Cititation</th>
                                        <th>Url</th>
                                </thead>
                                <tbody>
                                    <?php while ($row = $publications->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['title']) ?></td>
                                            <td><?= htmlspecialchars($row['year']) ?></td>
                                            <td><?= htmlspecialchars($row['citations']) ?></td>
                                            <td><?= htmlspecialchars($row['url']) ?></td>
                                            <td>
                                                <a href="?id=<?= $staff['id'] ?>&action=delete_publication&publication_id=<?= $row['id'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus publikasi ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    <?php if ($publications->rowCount() == 0): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data publikasi.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="sosmed" role="tabpanel">
                <div class="card border">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Sosial Media</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSosmedModal">
                            <i class="fas fa-plus"></i> Tambah Sosial Media
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Platform</th>
                                        <th>Url</th>
                                </thead>
                                <tbody>
                                    <?php while ($row = $social_medias->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['platform']) ?></td>
                                            <td><?= htmlspecialchars($row['url']) ?></td>
                                            <td>
                                                <a href="?id=<?= $staff['id'] ?>&action=delete_sosmed&sosmed_id=<?= $row['id'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus sodial media ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    <?php if ($social_medias->rowCount() == 0): ?>
                                        <tr>
                                            <td colspan="4" class="text-center">Belum ada data sosial media.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="pilar" role="tabpanel">
                <div class="card border">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Pilar Keilmuan Staff</h5>
                    </div>
                    <div class="card-body">
                        <form action="?action=save_pilar" method="POST">
                            <input type="hidden" name="staff_id" value="<?= $staff['id'] ?>">

                            <div class="row">
                                <?php foreach ($all_pilars as $pilar): ?>
                                    <?php
                                    // Cek apakah ID pilar ini ada di array milik staff
                                    $checked = in_array($pilar['id'], $my_pilars) ? 'checked' : '';
                                    ?>
                                    <div class="col-md-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                name="pilar_ids[]"
                                                value="<?= $pilar['id'] ?>"
                                                id="pilar_<?= $pilar['id'] ?>"
                                                <?= $checked ?>>
                                            <label class="form-check-label" for="pilar_<?= $pilar['id'] ?>">
                                                <?= htmlspecialchars($pilar['title']) ?> </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan Pilar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </section>
</div>

<div class="modal fade" id="addCertModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="?action=add_cert" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sertifikat Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="staff_id" value="<?= $staff['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Nama Sertifikat</label>
                        <input type="text" class="form-control" name="certificate_name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Penerbit (Issuer)</label>
                        <input type="text" class="form-control" name="issuer" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" class="form-control" name="year" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addCourseModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="?action=add_course" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Mata Kuliah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="staff_id" value="<?= $staff['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Nama Mata Kuliah</label>
                        <input type="text" class="form-control" name="course_name" required placeholder="Contoh: Pemrograman Web">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Semester</label>
                        <input type="text" class="form-control" name="semester" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addEducationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="?action=add_publication" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pendidikan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="staff_id" value="<?= $staff['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Jenjang</label>
                        <input type="text" class="form-control" name="degree" required placeholder="Contoh: Pemrograman Web">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Major</label>
                        <input type="text" class="form-control" name="major" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Institusi</label>
                        <input type="text" class="form-control" name="institution" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Mulai</label>
                        <input type="date" class="form-control" name="year_start" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Selesai</label>
                        <input type="date" class="form-control" name="year_end" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addPublicationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="?action=add_publication" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Publikasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="staff_id" value="<?= $staff['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="title" required placeholder="Contoh: Pemrograman Web">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="date" class="form-control" name="year" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Citation</label>
                        <input type="text" class="form-control" name="citations" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">url</label>
                        <input type="text" class="form-control" name="url" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="addSosmedModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="?action=add_sosmed" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Sosial Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="staff_id" value="<?= $staff['id'] ?>">

                    <div class="mb-3">
                        <label class="form-label">Platform</label>
                        <input type="text" class="form-control" name="platform" required placeholder="Contoh: Pemrograman Web">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Url</label>
                        <input type="text" class="form-control" name="url" required placeholder="Contoh: Ganjil 2024/2025">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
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