<?php
/**
 * FILE: admin/pages/article_member/create.php
 * FUNCTION: Form page to add new Article Project Member data
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ArticleProjectMemberController.php';

$page_title = 'Add Article Member';
$controller = new ArticleProjectMemberController();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->create();
}

// Fetch helper data
$projects = $controller->getAllProjects();
$members = $controller->getAllMembers();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Article Member</h3>
                <p class="text-subtitle text-muted">Add new article/publication record</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/article_member/index.php">Article Member</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Article Member Form</h5>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="project_id" class="form-label">Select Project <span class="text-danger">*</span></label>
                                <select class="form-control" id="project_id" name="project_id" required>
                                    <option value="">-- Choose Project --</option>
                                    <?php foreach ($projects as $project) { ?>
                                        <option value="<?php echo htmlspecialchars($project['id']); ?>">
                                            <?php echo htmlspecialchars($project['project_title']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lab_member_id" class="form-label">Select Member <span class="text-danger">*</span></label>
                                <select class="form-control" id="lab_member_id" name="lab_member_id" required>
                                    <option value="">-- Choose Member --</option>
                                    <?php foreach ($members as $member) { ?>
                                        <option value="<?php echo htmlspecialchars($member['id']); ?>">
                                            <?php echo htmlspecialchars($member['name']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">Article/Publication Title <span class="text-danger">*</span></label>
                                <input type="text"
                                    class="form-control"
                                    id="title"
                                    name="title"
                                    required
                                    placeholder="Enter article title">
                            </div>
                        </div>

                        <div class="col-md-6">
                             <div class="mb-3">
                                <label for="year" class="form-label">Year of Publication</label>
                                <input type="number"
                                    class="form-control"
                                    id="year"
                                    name="year"
                                    placeholder="e.g., 2024"
                                    min="1900" 
                                    max="<?php echo date('Y') + 1; ?>">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="<?php echo ADMIN_URL; ?>pages/article_member/index.php" class="btn btn-secondary">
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