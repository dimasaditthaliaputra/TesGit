<?php
/**
 * FILE: admin/pages/partner/getAll.php
 * FUNCTION: Fetches all partner data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PartnerController.php';

$controller = new PartnerController();

$data = $controller->getAll();

$partnerList = [];
foreach ($data as $partner) {
    // Corrected to use partner_logo and UPLOAD_DIR/UPLOAD_URL constants
    if ($partner['partner_logo'] && file_exists(UPLOAD_DIR . 'partner/' . $partner['partner_logo'])) {
        $photo = '<img src="' . UPLOAD_URL . 'partner/' . $partner['partner_logo'] . '" 
             alt="' . htmlspecialchars($partner['partner_name']) . '" 
             class="img-thumbnail"
             style="width:60px;height:60px;object-fit:cover;">
        ';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
             style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-user-friends fa-2x"></i>
        </div>
        ';
    }

    $partnerList[] = [
        'id' => $partner['id'],
        'partner_name' => $partner['partner_name'],
        'url' => $partner['url'],
        'partner_logo' => $photo
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $partnerList
]);