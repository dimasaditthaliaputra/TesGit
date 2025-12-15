<?php

/**
 * FILE: admin/pages/news/edit.php
 * FUNCTION: Form page to edit news
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/NewsController.php';

$page_title = 'Edit News';
$controller = new NewsController();

// Get News ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// Get news data
$news = $controller->getById($id);

if (!$news) {
    setFlashMessage('danger', 'News data not found!');
    redirect('admin/pages/news/index.php');
}

// --- PERBAIKAN 1: DEFINISI CSS SEBELUM HEADER ---
ob_start();
?>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/summernote/summernote-lite.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/compiled/css/form-editor-summernote.css">

<?php
$additional_css = ob_get_clean();

// Panggil header setelah variabel CSS siap
include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit News</h3>
                <p class="text-subtitle text-muted">Edit news content</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/news/index.php">News</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit News Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">News Title <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    value="<?php echo htmlspecialchars($news->title); ?>"
                                    required
                                    placeholder="Enter news title">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <?php
                            $isChecked = '';

                            if (isset($news->is_publish) && $news->is_publish == 1) {
                                $isChecked = 'checked';
                            } elseif (isset($news->is_publish) && ($news->is_publish == 'Published' || $news->is_publish == 1)) {
                                $isChecked = 'checked';
                            }
                            ?>

                            <input class="form-check-input" type="checkbox" id="is_publish" name="is_publish" value="1" <?php echo $isChecked; ?>>
                            <label class="form-check-label" for="is_publish">Publish This News?</label>
                            <div class="form-text">If disabled, the news will be saved as Draft.</div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="content" class="form-label">News Content</label>
                        <textarea class="form-control" id="content" name="content" rows="3"><?php echo htmlspecialchars($news->content); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">News Photo</label>

                        <input type="file"
                            class="form-control"
                            id="image_name"
                            name="image_name"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB. Leave empty if you don't want to change the image.</small>

                        <div id="image-preview-container" class="my-2" style="<?php echo $news->image_name ? 'display: block;' : 'display: none;'; ?>">
                            <img src="<?php echo UPLOAD_URL . 'news/' . $news->image_name; ?>"
                                alt="News Photo"
                                class="img-thumbnail"
                                id="img-preview"
                                style="max-width: 200px;">
                            <p class="text-muted small mt-1" id="img-caption">Current News Photo</p>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/news/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update News
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
// --- PERBAIKAN 2: GUNAKAN OB_START UNTUK JS AGAR KONSISTEN ---
ob_start();
?>
<script src="<?= BASE_URL ?>assets/mazer/extensions/summernote/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        console.log("Document ready, initializing Summernote...");

        // Initialize Summernote
        try {
            $("#content").summernote({
                height: 300,
                placeholder: "Type something here...",
                tabsize: 2,

                toolbar: [
                    ["style", ["style"]],
                    ["font", ["bold", "italic", "underline", "clear"]],
                    ["fontsize", ["fontsize"]],
                    ["color", ["color"]],
                    ["para", ["ul", "ol", "paragraph"]],
                    ["table", ["table"]],
                    ["insert", ["link", "picture"]],
                    ["view", ["fullscreen", "codeview", "help"]]
                ],

                fontSizes: ["8", "9", "10", "11", "12", "14", "16", "18", "20", "24", "28", "36", "48"],

                callbacks: {
                    onInit: function() {
                        console.log("✅ Summernote initialized successfully!");
                    }
                }
            });

        } catch (err) {
            console.error("❌ Error initializing Summernote:", err);
        }
    });

    $('#image_name').change(function(e) {
        const file = e.target.files[0];
        const container = $('#image-preview-container');
        let img = $('#img-preview');
        let caption = $('#img-caption');

        if (file) {
            if (file.size > 524288) {
                alert("Ukuran file terlalu besar! Maksimal 500KB");
                $(this).val('');
                container.hide();
                return;
            }

            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Format file tidak valid! Gunakan JPG, JPEG, atau PNG");
                $(this).val('');
                container.hide();
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                container.show();

                if (!img.length) {
                    img = $('<img>')
                        .attr('id', 'img-preview')
                        .addClass('img-thumbnail')
                        .css('max-width', '200px');
                    container.append(img);

                    caption = $('<p>')
                        .attr('id', 'img-caption')
                        .addClass('text-muted small mt-1');
                    container.append(caption);
                }

                img.attr('src', e.target.result);
                caption.text('Preview Gambar Baru');
            }
            reader.readAsDataURL(file);
        } else {
            container.hide();
            img.attr('src', '');
        }
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>