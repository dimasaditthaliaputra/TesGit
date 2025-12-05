<?php
/**
 * FILE: admin/pages/subpillars/create.php
 * FUNCTION: Form to add new sub-pillar
 */

require_once __DIR__ . '/../../../includes/config.php';
// Pastikan path database.php benar (biasanya satu folder dengan config)
require_once __DIR__ . '/../../../includes/database.php'; 
require_once __DIR__ . '/../../../controllers/SubPillarsController.php';

// PERBAIKAN: Kurang tanda slash '/' di awal path models
require_once __DIR__ . '/../../../models/Pilars.php'; 

$page_title = 'Add New Sub-pillar';

$database = new Database();
$db = $database->getConnection();

$controller = new SubPillarsController(); 

$pillarsModel = new Pilars($db);
$stmtPillars = $pillarsModel->readAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add New Sub-pillar</h3>
                <p class="text-subtitle text-muted">Add new sub-pillar data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/subpillars/index.php">Sub-pillar</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add New</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Add New Sub-pillar Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="pilar_id" class="form-label">Parent Pillar <span class="text-danger">*</span></label>
                        <select class="form-select" id="pilar_id" name="pilar_id" required>
                            <option value="" selected disabled>-- Select Parent Pillar --</option>
                            <?php
                            while ($row = $stmtPillars->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='" . $row['id'] . "'>" . $row['title'] . "</option>";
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
                            required
                            placeholder="Enter sub-pillar name">
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/subpilars/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Data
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