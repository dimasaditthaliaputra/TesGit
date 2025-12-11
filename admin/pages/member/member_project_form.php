<?php
/**
 * FILE: admin/pages/member/member_project_form.php
 * FUNCTION: Partial form to select projects for a member using checkboxes.
 * Variables required:
 * - $controller (MemberController instance)
 * - $member_projects (Array of project IDs already selected, default [])
 */

// Pastikan variabel $member_projects sudah didefinisikan (dari create.php & edit.php)
if (!isset($member_projects) || !is_array($member_projects)) {
    $member_projects = [];
}

// Dapatkan semua proyek yang tersedia dari Controller
$all_projects = $controller->getAllProjects();

?>

<div class="pt-3">
    <div class="col-md-12">
        <div class="mb-3">
            <label class="form-label">Projects Assigned <span class="text-danger">*</span></label>
            <div class="form-group border rounded p-3" style="max-height: 250px; overflow-y: auto;">
                <?php if (empty($all_projects)) { ?>
                    <p class="text-muted">No projects available. Please add projects first.</p>
                <?php } else { ?>
                    <?php foreach ($all_projects as $project) {
                        $project_id = htmlspecialchars($project['id']);
                        $project_title = htmlspecialchars($project['project_title']);
                        
                        // Cek apakah proyek ini sudah dipilih
                        // Cast ID ke string untuk perbandingan yang konsisten
                        $is_checked = in_array((string)$project_id, array_map('strval', $member_projects));
                        $checkbox_id = "project_check_" . $project_id;
                    ?>
                        <div class="form-check mb-1">
                            <input type="checkbox"
                                class="form-check-input project-checkbox"
                                name="projects[]"
                                id="<?php echo $checkbox_id; ?>"
                                value="<?php echo $project_id; ?>"
                                <?php echo $is_checked ? 'checked' : ''; ?>>

                            <label class="form-check-label" for="<?php echo $checkbox_id; ?>">
                                <?php echo $project_title; ?>
                            </label>
                        </div>
                    <?php } ?>
                <?php } ?>
                <input type="hidden" name="projects[]" value="" /> 
            </div>
            <small class="text-muted">Select one or more projects assigned to this member.</small>
        </div>
    </div>
</div>