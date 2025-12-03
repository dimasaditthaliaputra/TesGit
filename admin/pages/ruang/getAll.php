<?php
/**
 * FILE: admin/pages/ruang/getAll.php
 * FUNCTION: Get all room data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/RuanganController.php';

$controller = new RuanganController();

$data = $controller->getAll(); // $data is PDOStatement

$roomList = [];
foreach ($data as $room) { 
    // Lakukan mapping nilai 1/0 ke string status
    $status_text = 'Tidak Dikenal';
    if (isset($room['is_accessible'])) {
        // Asumsi 1 = Tersedia, 0 = Tidak Tersedia (atau status lain)
        // Berdasarkan gambar database, [v] umumnya berarti TRUE / 1
        if ((int)$room['is_accessible'] === 1) { // <-- BARIS INI SALAH JIKA DATABASE MENYIMPAN STRING
            $status_text = 'Available';
        } else if ((int)$room['is_accessible'] === 0) { // <-- BARIS INI SALAH JIKA DATABASE MENYIMPAN STRING
            $status_text = 'Unavailable'; 
        } else {
            // Anda bisa tambahkan logika untuk 'Maintenance' jika ada kolom lain.
            // Saat ini, kita fokus pada is_accessible (0/1).
        }
    }
    
    $status_text = $room['is_accessible'] ?? 'Tidak Dikenal'; // Ambil nilai string dari database

    $roomList[] = [
        'id_room' => $room['id_room'],
        'room_name' => $room['room_name'],
        'location' => $room['location'],
        'capacity' => $room['capacity'],
        'is_accessible' => $status_text, // <-- LANGSUNG MENGIRIM STRING DARI DB
        'image_room' => $room['image_room'] ? UPLOAD_URL . 'ruang/' . $room['image_room'] : null
    ];
}

header('Content-Type: application/json');

echo json_encode([
    'data' => $roomList
]);
?>