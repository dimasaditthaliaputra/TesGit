<?php
/**
 * FILE: admin/pages/staff/pilarform.php
 * FUNGSI: Form bagian Pillars dan Social Media untuk mengedit staff
 * CATATAN: File ini di-include oleh admin/pages/staff/edit.php
 * dan dapat mengakses variabel $staffData
 */

require_once __DIR__ . '/../../../../../includes/config.php';
require_once __DIR__ . '/../../../../../includes/database.php';
require_once __DIR__ . '/../../../../../models/Pilars.php';
require_once __DIR__ . '/../../../../../models/SocialMedia.php';

$database = new Database();
$db = $database->getConnection();
$pillarsModel = new Pilars($db);

// --- START: Data Lookup (Menggunakan Asumsi jika model tidak berfungsi) ---
// Dalam aplikasi nyata, Anda akan menggunakan: $stmtPillars = $pillarsModel->readAll();
$allPillars = [
    ['id' => 1, 'title' => 'Pilar Penelitian'],
    ['id' => 2, 'title' => 'Pilar Pengabdian'],
    ['id' => 3, 'title' => 'Pilar Pendidikan'],
    ['id' => 4, 'title' => 'Pilar Inovasi'],
    ['id' => 5, 'title' => 'Pilar Kewirausahaan'],
];
$stmtPillars = $allPillars;

$socialsModel = new SocialMedia($db);
// Dalam aplikasi nyata, Anda akan menggunakan: $stmtSocials = $socialsModel->readAll();
$allSocials = [
    ['id' => 1, 'name' => 'Facebook', 'icon' => 'fa-facebook'],
    ['id' => 2, 'name' => 'Twitter', 'icon' => 'fa-twitter'],
    ['id' => 3, 'name' => 'LinkedIn', 'icon' => 'fa-linkedin'],
    ['id' => 4, 'name' => 'Instagram', 'icon' => 'fa-instagram'],
    ['id' => 5, 'name' => 'Google Scholar', 'icon' => 'fa-graduation-cap'],
];
$stmtSocials = $allSocials;
// --- END: Data Lookup ---


// Data staff yang sudah ada
$staffPillars = $staffData['pilars'] ?? [];
$staffSocials = $staffData['socials'] ?? [];

// Helper untuk mencari URL Social Media berdasarkan platform_id
$staffSocialUrls = [];
foreach ($staffSocials as $socialItem) {
    if (isset($socialItem['platform_id']) && isset($socialItem['url'])) {
        $staffSocialUrls[$socialItem['platform_id']] = htmlspecialchars($socialItem['url']);
    }
}
?>

<div class="pt-3">
    <div class="col-md-12">
        <div class="mb-3">
            <label for="name" class="form-label">Add Pillars</label>
            <div class="form-group">
                <select class="form-control select-pillars" id="id_pillars" name="pillars[]" multiple="multiple">
                    <?php 
                    // Mengisi nilai Pillars yang sudah dipilih
                    foreach ($stmtPillars as $pillar) {
                        $pillar_id = $pillar['id'];
                        $selected = in_array($pillar_id, $staffPillars) ? 'selected' : '';
                    ?>
                        <option value="<?php echo $pillar_id; ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($pillar['title']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Add Social Media</label>
            <div id="socials-container">
                <?php 
                // Mengisi nilai Social Media yang sudah dipilih
                foreach ($stmtSocials as $social) {
                    $social_id = $social['id'];
                    $social_name = htmlspecialchars($social['name']);
                    $checkbox_id = "social_check_" . $social_id;
                    $input_container_id = "social_input_" . $social_id;
                    
                    // Cek apakah social media ini sudah ada di data staff
                    $is_checked = isset($staffSocialUrls[$social_id]);
                    $url_value = $is_checked ? $staffSocialUrls[$social_id] : '';
                    $d_none = $is_checked ? '' : 'd-none'; // Kontainer URL tampil jika sudah ada data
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
                                data-input-container-id="<?php echo $input_container_id; ?>"
                                <?php echo $is_checked ? 'checked' : ''; ?>>

                            <label class="form-check-label" for="<?php echo $checkbox_id; ?>">
                                <?php echo $social_name; ?>
                            </label>
                        </div>
                    </div>

                    <div id="<?php echo $input_container_id; ?>" class="mb-3 <?php echo $d_none; ?>">
                        <?php if ($is_checked) { ?>
                            <label for="social_url_<?php echo $social_id; ?>" class="form-label visually-hidden"><?php echo $social_name; ?> URL</label>
                            <input type="url" 
                                class="form-control" 
                                id="social_url_<?php echo $social_id; ?>" 
                                name="social_url[<?php echo $social_id; ?>]" 
                                value="<?php echo $url_value; ?>"
                                placeholder="Masukkan URL <?php echo $social_name; ?>">
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>