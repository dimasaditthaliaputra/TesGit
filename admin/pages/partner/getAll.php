<?php
/**
 * FILE: admin/pages/partner/getAll.php
 * FUNGSI: Menghapus data partner
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PartnerController.php';

$controller = new PartnerController();

$data = $controller->getAll();

$partnerList = [];
foreach ($data as $partner) {
    $partnerList[] = [
        'id' => $partner['id'],   
        'partner_name' => $partner['partner_name'],
        'url' => $partner['url'],
        'partner_logo' => UPLOAD_URL . 'partner/' . $partner['partner_logo']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $partnerList
]);

?>
