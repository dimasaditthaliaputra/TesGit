<?php
/**
 * FILE: admin/pages/news/edit.php
 * FUNCTION: Form page to edit news
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/NewsController.php';

$page_title = 'Edit News';
$use_summernote = true; // IMPORTANT: Flag to disable app.js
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
        <div class="card">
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

                    <div class="form-group mb-3">
                        <label for="content" class="form-label">News Content</label>
                        <textarea class="form-control" id="content" name="content" rows="3"><?php echo htmlspecialchars($news->content);?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_name" class="form-label">Main Image</label>
                        
                        <?php if ($news->image_name): ?>
                        <div class="mb-2">
                            <img src="<?php echo UPLOAD_URL . 'news/' . $news->image_name; ?>" 
                                 alt="Current Photo" 
                                 class="img-thumbnail"
                                 style="max-width: 200px;">
                            <p class="text-muted small mt-1">Current image</p>
                        </div>
                        <?php endif; ?>
                        
                        <input type="file" 
                               class="form-control" 
                               id="image_name" 
                               name="image_name" 
                               accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB. Leave empty if you don't want to change the image.</small>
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
$additional_js = '
<script src="../../../assets/mazer/extensions/summernote/summernote-lite.min.js"></script>

<script>
console.log("=== SUMMERNOTE DEBUG START ===");
console.log("jQuery loaded:", typeof $ !== "undefined");
console.log("jQuery version:", typeof $.fn !== "undefined" ? $.fn.jquery : "N/A");
console.log("Summernote available:", typeof $.fn.summernote !== "undefined");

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
        
    } catch(err) {
        console.error("❌ Error initializing Summernote:", err);
    }
});

// Image preview before upload
document.getElementById("image_name").addEventListener("change", function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.size > 2097152) {
            alert("File size too large! Maximum 2MB");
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

console.log("=== SUMMERNOTE DEBUG END ===");
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>