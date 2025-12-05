<?php
/**
 * FILE: admin/pages/publish_articles/edit.php
 * FUNCTION: Halaman form untuk mengedit publish article
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../controllers/PublishArticlesController.php';

$page_title = 'Edit Publish Article';
$controller = new PublishArticlesController();

// 1. Get ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

// 3. Get Article Data (Data lama untuk mengisi form)
$article = $controller->getById($id);

// Jika data tidak ditemukan, redirect balik
if (!$article) {
    // Fungsi setFlashMessage & redirect diasumsikan ada di helpers/functions.php
    // Jika tidak bisa panggil helper, bisa pakai session manual
    // setFlashMessage('danger', 'Article data not found!');
    header("Location: " . ADMIN_URL . "pages/publisharticles/index.php");
    exit;
}

// 4. Get List Projects (Untuk Dropdown)
$database = new Database();
$db = $database->getConnection();
$query_projects = "SELECT id, project_title FROM projects ORDER BY project_title ASC";
$stmt_projects = $db->prepare($query_projects);
$stmt_projects->execute();
$projects = $stmt_projects->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Publish Article</h3>
                <p class="text-subtitle text-muted">Edit existing research article data.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/publish_articles/index.php">Publish Articles</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Form Edit Article</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    
                    <div class="mb-3">
                        <label for="project_id" class="form-label">Project Name <span class="text-danger">*</span></label>
                        <select class="form-select" id="project_id" name="project_id" required>
                            <option value="">-- Select Project --</option>
                            <?php foreach ($projects as $proj): ?>
                                <?php 
                                    // Logika untuk menandai project yang sudah terpilih sebelumnya
                                    $selected = ($proj['id'] == $article['project_id']) ? 'selected' : ''; 
                                ?>
                                <option value="<?php echo $proj['id']; ?>" <?php echo $selected; ?>>
                                    <?php echo htmlspecialchars($proj['project_title']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="title" class="form-label">Article Title <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="title" 
                               name="title" 
                               value="<?php echo htmlspecialchars($article['title']); ?>"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="year" class="form-label">Publication Year <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control" 
                               id="year" 
                               name="year" 
                               value="<?php echo htmlspecialchars($article['year']); ?>"
                               required 
                               min="1900" 
                               max="<?php echo date('Y') + 5; ?>">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/publish_articles/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Data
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
    document.querySelector("form").addEventListener("submit", function(e) {
        const yearInput = document.getElementById("year");
        if (yearInput.value.length !== 4) {
            e.preventDefault();
            alert("Please enter a valid 4-digit year.");
            yearInput.focus();
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>