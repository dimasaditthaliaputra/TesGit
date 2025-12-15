<?php

/**
 * FILE: admin/pages/video/create.php
 * FUNGSI: Halaman form khusus untuk menambah Video
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/VideoController.php';

$page_title = 'Add Video';
$controller = new VideoController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

ob_start();
?>

<style>
    .form-label { font-weight: 600; }
</style>

<?php
$additional_css = ob_get_clean();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Video</h3>
                <p class="text-subtitle text-muted">Add new video URL to gallery</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/video/index.php">Video</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Add Video Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data" id="form-video">
                    
                    <input type="hidden" name="media_type" value="video">

                    <div class="mb-3">
                        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="title" 
                               name="title" 
                               required 
                               placeholder="Enter video title">
                    </div>

                    <div class="mb-3">
                        <label for="video_url" class="form-label">YouTube URL <span class="text-danger">*</span></label>
                        <input type="url" 
                               class="form-control" 
                               id="video_url" 
                               name="video_url" 
                               required
                               placeholder="https://www.youtube.com/watch?v=...">
                        <div class="form-text">Paste the full YouTube URL here (e.g. https://www.youtube.com/watch?v=dQw4w9WgXcQ).</div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter video description..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="<?php echo ADMIN_URL; ?>pages/video/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Video
                        </button>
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