<?php
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RolesController.php';

$page_title = 'Data User Roles';
$controller = new RolesController();

$roles = $controller->getAllowedRoles();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data User Roles</h3>
                <p class="text-subtitle text-muted">Kelola daftar role untuk user</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">User Roles</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">

            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Daftar Role</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/roles/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Role
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-roles">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Role</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if (!empty($roles)): ?>
                                <?php $no = 1;
                                foreach ($roles as $r): ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><strong><?php echo htmlspecialchars($r['role_name']); ?></strong></td>
                                        <td>
                                            <div class="btn-group">

                                                <a href="<?php echo ADMIN_URL; ?>pages/roles/edit.php?id=<?php echo $r['id']; ?>"
                                                    class="btn btn-sm btn-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>

                                                <a href="<?php echo ADMIN_URL; ?>pages/roles/delete.php?id=<?php echo $r['id']; ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Hapus role ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">Tidak ada data role</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../../../includes/admin_footer.php'; ?>