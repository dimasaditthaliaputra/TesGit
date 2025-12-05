<?php

/**
 * FILE: admin/pages/institution/getAll.php
 * FUNCTION: Get all institution profile data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/InstitutionController.php'; 

$controller = new InstitutionController();
$stmt = $controller->getAll();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$institutionList = [];
foreach ($data as $institution) {
    $logo_path = $institution['logo_image_path'];
    $file_path = UPLOAD_DIR . 'institution/' . $logo_path;
    $file_url = UPLOAD_URL . 'institution/' . $logo_path;

    if ($logo_path && file_exists($file_path)) {
        $photo = '<div class="d-flex justify-content-center align-items-center" style="height:60px;">
                     <img src="' . $file_url . '" 
                         alt="' . htmlspecialchars($institution['lab_name']) . '" 
                         class="img-thumbnail" 
                         style="width:60px;height:60px;object-fit:cover;">
                 </div>';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
              style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-building fa-2x"></i> </div>
        ';
    }

    $institutionList[] = [
        'id_profile' => $institution['id_profile'],
        'lab_name' => $institution['lab_name'],
        'address_city' => $institution['address_city'],
        'phone_number' => $institution['phone_number'],
        'operating_hours' => $institution['operating_hours'],
        'logo_image_path' => $photo,
        'head_of_lab_name' => isset($institution['head_of_lab_name']) ? htmlspecialchars($institution['head_of_lab_name']) : 'N/A'
    ];


}

return $institutionList;