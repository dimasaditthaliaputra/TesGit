<?php
require_once __DIR__ . '/../../../../../includes/config.php';
require_once __DIR__ . '/../../../../../includes/database.php';
require_once __DIR__ . '/../../../../../models/Pilars.php';
require_once __DIR__ . '/../../../../../models/SocialMedia.php';

$database = new Database();
$db = $database->getConnection();
$pillarsModel = new Pilars($db);
// Membaca data Pillars
$stmtPillars = $pillarsModel->readAll();


$socialsModel = new SocialMedia($db);
// PERBAIKAN: Gunakan variabel baru untuk hasil SocialMedia
$stmtSocials = $socialsModel->readAll();
?>

<div class="pt-3">
    <div class="col-md-12">
        <div class="mb-3">
            <label for="name" class="form-label">Add Pillars</label>
            <div class="form-group">
                <select class="form-control select-pillars" id="id_pillars" name="pillars[]" multiple="multiple">
                    <?php foreach ($stmtPillars as $pillar) { ?>
                        <option value="<?php echo $pillar['id']; ?>"><?php echo $pillar['title']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Add Social Media</label>
            <div id="socials-container">
                <?php foreach ($stmtSocials as $social) {
                    // Gunakan ID unik untuk checkbox dan data-attribute untuk targeting JS
                    $social_id = htmlspecialchars($social['id']);
                    $social_name = htmlspecialchars($social['name']);
                    $checkbox_id = "social_check_" . $social_id;
                    $input_container_id = "social_input_" . $social_id;
                ?>
                    <div class="form-check mb-2">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox"
                                class="form-check-input social-checkbox"
                                name="social_media_id[]"
                                id="<?php echo $checkbox_id; ?>"
                                value="<?php echo $social_id; ?>"
                                data-social-id="<?php echo $social_id; ?>"
                                data-social-name="<?php echo $social_name; ?>"
                                data-input-container-id="<?php echo $input_container_id; ?>">

                            <label class="form-check-label" for="<?php echo $checkbox_id; ?>">
                                <?php echo $social_name; ?>
                            </label>
                        </div>
                    </div>

                    <div id="<?php echo $input_container_id; ?>" class="mb-3 d-none">
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>