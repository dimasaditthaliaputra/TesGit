<?php

/**
 * FILE: admin/pages/video/edit.php
 * FUNGSI: Halaman form untuk mengedit data video/gallery
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/VideoController.php';

$page_title = 'Edit Video';
$controller = new VideoController();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

$video = $controller->getById($id);

if (!$video) {
    setFlashMessage('danger', 'Data Video tidak ditemukan!');
    redirect('admin/pages/video/index.php');
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Video</h3>
                <p class="text-subtitle text-muted">Update video information</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/video/index.php">Video</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Video Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="media_type" value="<?php echo htmlspecialchars($video['media_type']); ?>">

                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    value="<?php echo htmlspecialchars($video['title']); ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="video_url" class="form-label">YouTube URL <span class="text-danger">*</span></label>
                                <input type="url"
                                    class="form-control"
                                    id="video_url"
                                    name="video_url"
                                    value="<?php echo htmlspecialchars($video['video_url']); ?>"
                                    placeholder="https://www.youtube.com/watch?v=..."
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control"
                                    id="description"
                                    name="description"
                                    rows="5"><?php echo htmlspecialchars($video['description']); ?></textarea>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="<?php echo ADMIN_URL; ?>pages/video/index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Video
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
ob_start();
?>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>