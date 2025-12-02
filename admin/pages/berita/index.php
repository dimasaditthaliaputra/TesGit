<?php
/**
 * FILE: admin/pages/berita/index.php
 * FUNGSI: Halaman untuk menampilkan daftar berita
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BeritaController.php';

$page_title = 'Data Berita';
$controller = new BeritaController();

// Handle pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;

$result = $controller->getPaginated($page, $limit);
$beritaList = $result['data'];
$pagination = $result['pagination'];
$total = $result['total'];

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Berita</h3>
                <p class="text-subtitle text-muted">Kelola berita dan pengumuman Lab InLET</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Berita</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Daftar Berita</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/berita/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Berita
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-berita">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%">Gambar</th>
                                <th>Judul</th>
                                <th>Isi Berita</th>
                                <th>Tanggal Publish</th>
                                <th>Status</th>
                                <th>Penulis</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = ($page - 1) * $limit + 1;
                            while ($berita = $beritaList->fetch()):
                                $penulis = isset($berita['created_by_name']) ? $berita['created_by_name'] : 'Unknown'; 
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php if ($berita['image_name']): ?>
                                        <img src="<?php echo UPLOAD_URL . 'berita/' . $berita['image_name']; ?>" 
                                             alt="Thumb" 
                                             class="img-thumbnail" 
                                             style="width: 60px; height: 60px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center" 
                                             style="width: 60px; height: 60px; border-radius: 4px;">
                                            <i class="fas fa-image fa-2x"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($berita['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr(strip_tags($berita['content']), 0, 50)) . '...'; ?></td>
                                <td><?php echo htmlspecialchars($berita['publish_date']); ?></td>
                                <td>
                                    <?php if ($berita['is_publish'] == 1): ?>
                                    <span class="badge bg-success">Published</span>
                                    <?php else: ?>
                                    <span class="badge bg-warning text-dark">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($penulis); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo ADMIN_URL; ?>pages/berita/edit.php?id=<?php echo $berita['id']; ?>" 
                                           class="btn btn-sm btn-warning" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?php echo ADMIN_URL; ?>pages/berita/delete.php?id=<?php echo $berita['id']; ?>" 
                                           class="btn btn-sm btn-danger" 
                                           title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            
                            <?php if ($total == 0): ?>
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data berita</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($pagination['total_pages'] > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                        </li>
                        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                        <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        </li>
                        <?php endfor; ?>
                        <li class="page-item <?php echo ($page >= $pagination['total_pages']) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                        </li>
                    </ul>
                </nav>
                <?php endif; ?>

                <div class="text-muted mt-3">
                    Menampilkan <?php echo min($limit, $total); ?> dari <?php echo $total; ?> data
                </div>
            </div>
        </div>
    </section>
</div>

<?php include __DIR__ . '/../../../includes/admin_footer.php'; ?>