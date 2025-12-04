<?php
/**
 * FILE: admin/pages/products/getAll.php
 * FUNCTION: Get all products data for DataTables (Translated to English)
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProductsController.php';

$controller = new ProductsController();
$data = $controller->getAll();

$productsList = [];
foreach ($data as $product) {
    $link = isset($product['product_link']) ? $product['product_link'] : null;

    if ($product['image_name'] && file_exists(UPLOAD_DIR . 'product/' . $product    ['image_name'])) {
        $photo = '<img src="' . UPLOAD_URL . 'product/' . $product  ['image_name'] . '" 
             alt="' . htmlspecialchars($product ['product_name']) . '" 
             class="img-thumbnail"
             style="width:60px;height:60px;object-fit:cover;">
    ';
    } else {
        $photo = '
        <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" 
             style="width:60px;height:60px;border-radius:4px;">
            <i class="fas fa-user fa-2x"></i>
        </div>
    ';
    }

    $productsList[] = [
        'id' => $product['id'],
        'product_name' => $product['product_name'],
        'description' => substr(strip_tags($product['description']), 0, 100) . '...',
        'image_name' => $photo,
        'release_date' => $product['release_date'],
        'product_link' => $link 
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $productsList
]);
?>