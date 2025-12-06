<?php

/**
 * FILE: admin/pages/news/create.php
 * FUNCTION: Form page to add new news
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/NewsController.php';

$page_title = 'Add News';
$controller = new NewsController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

// --- PERBAIKAN DIMULAI DARI SINI ---

// 1. Definisikan CSS Tambahan DULU sebelum Header dipanggil
ob_start();
?>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/extensions/summernote/summernote-lite.css">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/mazer/compiled/css/form-editor-summernote.css">

<?php
$additional_css = ob_get_clean();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add News</h3>
                <p class="text-subtitle text-muted">Post new news or announcements</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/news/index.php">News</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Add News Form</h5>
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
                                    required
                                    placeholder="Enter news title">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_publish" name="is_publish" value="1" checked>
                            <label class="form-check-label" for="is_publish">Publish This News?</label>
                            <div class="form-text">If disabled, the news will be saved as Draft.</div>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="content" class="form-label">News Content</label>
                        <textarea class="form-control" id="content" name="content" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Main Image</label>
                        <input type="file"
                            class="form-control"
                            id="image_name"
                            name="image_name"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB</small>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/news/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Post News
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
<script src="<?= BASE_URL ?>assets/mazer/extensions/summernote/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        console.log("Document ready, initializing Summernote...");

        // Check if textarea exists
        console.log("Textarea #content found:", $("#content").length);

        // Initialize Summernote with minimal configuration
        try {
            $("#content").summernote({
                height: 300,
                placeholder: "Type something here...",
                tabsize: 2,

                toolbar: [
                    ["style", ["style"]],
                    ["font", ["bold", "italic", "underline", "clear"]],
                    ["fontname", ["fontname"]],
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

                        // Check editor elements after init
                        setTimeout(function() {
                            console.log("Editor container found:", $(".note-editor").length);
                            console.log("Editable area found:", $(".note-editable").length);
                            console.log("Font dropdown found:", $(".dropdown-fontname").length);
                            console.log("Font dropdown items:", $(".dropdown-fontname .dropdown-item").length);
                        }, 500);
                    },
                    onChange: function(contents, $editable) {
                        console.log("Content changed");
                    }
                }
            });

            console.log("Summernote initialization complete");

        } catch (err) {
            console.error("❌ Error initializing Summernote:", err);
        }
    });

    // Image preview before upload
    document.getElementById("image_name").addEventListener("change", function(e) {
        const file = e.target.files[0];
        if (file) {
            if (file.size > 512000) {
                alert("File size too large! Maximum 500KB");
                e.target.value = "";
                return;
            }
            const validTypes = ["image/jpeg", "image/jpg", "image/png"];
            if (!validTypes.includes(file.type)) {
                alert("Invalid file format! Use JPG, JPEG, or PNG");
                e.target.value = "";
                return;
            }
        }
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>