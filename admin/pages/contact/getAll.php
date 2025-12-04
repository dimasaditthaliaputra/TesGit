<?php
/**
 * FILE: admin/pages/galery/getAll.php
 * FUNCTION: Get all gallery data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/ContactController.php';

$controller = new ContactController();

$data = $controller->getAll();

$contactList = [];
foreach ($data as $contact) {
    $contactList[] = [
        'id' => $contact['id'],
        'name' => $contact['name'],
        'institution' => $contact['institution'],
        'email' => $contact['email'],
        'phone_number' => $contact['phone_number'],
        'message' => substr(strip_tags($contact['message']), 0, 100) . '...',
        'submit_date' => date('d F Y H:i', strtotime($contact['submit_date']))
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $contactList
]);
?>