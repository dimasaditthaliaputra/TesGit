<?php
/**
 * FILE: admin/pages/subpillars/edit.php
 * FUNGSI: Halaman form untuk mengedit sub-pillar
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../includes/database.php';
require_once __DIR__ . '/../../../controllers/SubPillarsController.php';
require_once __DIR__ . '/../../../models/Pilars.php'; // Butuh model Parent untuk dropdown

$page_title = 'Edit Sub-pillar';

$database = new Database();
$db = $database->getConnection();

$controller = new SubPillarsController(); 
$pillarsModel = new Pilars($db);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id);
}

$subPillar = $controller->getById($id);

if (!$subPillar) {
    header('Location: ' . ADMIN_URL . 'pages/subpillars/index.php');
    exit;
}

$stmtPillars = $pillarsModel->readAll();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Sub-pillar</h3>
                <p class="text-subtitle text-muted">Edit data sub-pillar</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/subpillars/index.php">Sub-pillar</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Form Edit Sub-pillar</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    
                    <div class="mb-3">
                        <label for="pilar_id" class="form-label">Parent Pillar <span class="text-danger">*</span></label>
                        <select class="form-select" id="pilar_id" name="pilar_id" required>
                            <option value="">-- Select Parent Pillar --</option>
                            <?php
                            while ($row = $stmtPillars->fetch(PDO::FETCH_ASSOC)) {
                                $selected = ($row['id'] == $subPillar['pilar_id']) ? 'selected' : '';
                                
                                echo "<option value='" . $row['id'] . "' $selected>" . $row['title'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Sub-pillar Name <span class="text-danger">*</span></label>
                        <input type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="<?php echo htmlspecialchars($subPillar['name']); ?>"
                            required
                            placeholder="Enter sub-pillar name">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/subpillars/index.php" class="btn btn-secondary">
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
include __DIR__ . '/../../../includes/admin_footer.php';
?>