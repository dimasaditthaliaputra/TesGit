<?php
/**
 * FILE: admin/pages/products/getAll.php
 * FUNCTION: Get all products data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ProductsController.php';

$controller = new ProductsController();

$data = $controller->getAll();

$productsList = [];
foreach ($data as $product) {
    $productsList[] = [
        'id' => $product['id'],
        'product_name' => $product['product_name'],
        'description' => substr(strip_tags($product['description']), 0, 100) . '...',
        'image_name' => $product['image_name'] ? UPLOAD_URL . 'products/' . $product['image_name'] : null,
        'release_date' => $product['release_date'],
        'product_link' => $product['product_link']
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $productsList
]);
?>