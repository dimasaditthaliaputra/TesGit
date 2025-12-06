<?php
/**
 * FILE: admin/pages/project/edit.php
 * FUNCTION: Form page to edit a project
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProjectController.php';

$page_title = 'Edit Project';
$controller = new ProjectController();

// Get ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($id); // This will redirect to index.php after completion
}

// Get data
$project = $controller->getById($id);

if (!$project) {
    // Assuming setFlashMessage is available globally or you need to handle it differently
    // setFlashMessage('danger', 'Project data not found!');
    header("Location: " . ADMIN_URL . "pages/project/index.php");
    exit;
}

// Format date for HTML input (YYYY-MM-DD)
$start_date_val = date('Y-m-d', strtotime($project['start_date']));
$end_date_val = ($project['end_date']) ? date('Y-m-d', strtotime($project['end_date'])) : '';

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Edit Project</h3>
                <p class="text-subtitle text-muted">Edit existing project data.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/project/index.php">Project</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Edit Project Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_title" class="form-label">Project Title <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="project_title"
                                    name="project_title"
                                    value="<?php echo htmlspecialchars($project['project_title']); ?>"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <input type="text"
                                    class="form-control"
                                    id="category"
                                    name="category"
                                    value="<?php echo htmlspecialchars($project['category']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="start_date" class="form-label">Start Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="start_date" name="start_date" required value="<?php echo $start_date_val; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date_val; ?>" <?php echo ($project['is_present'] == 1) ? 'disabled' : ''; ?>>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" id="is_present" name="is_present" value="1" <?php echo ($project['is_present'] == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="is_present">
                                    Currently Ongoing (Present)
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="short_description" class="form-label">Short Description <span class="text-danger">*</span></label>
                        <textarea class="form-control"
                            id="short_description"
                            name="short_description"
                            rows="5"
                            required><?php echo htmlspecialchars($project['short_description']); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/project/index.php" class="btn btn-secondary">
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
// JS Script to toggle End Date based on "Is Present" checkbox
$additional_js = '
<script>
    const isPresentCheckbox = document.getElementById("is_present");
    const endDateInput = document.getElementById("end_date");

    isPresentCheckbox.addEventListener("change", function() {
        if (this.checked) {
            endDateInput.value = "";
            endDateInput.disabled = true;
        } else {
            endDateInput.disabled = false;
        }
    });
</script>
';

include __DIR__ . '/../../../includes/admin_footer.php';
?>