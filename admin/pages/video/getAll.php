<?php

/**
 * FILE: admin/pages/video/getAll.php
 * FUNCTION: Get all video data for DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/VideoController.php';

$controller = new VideoController();

$data = $controller->getAll();
$videoList = [];

foreach ($data as $video) {
    $preview = '';

    if (!empty($video['video_url'])) {
        $url = $video['video_url'];

        $embedUrl = preg_replace(
            "/\s*[a-zA-Z\/\/:\.]*youtu(be.com\/watch\?v=|.be\/)([a-zA-Z0-9\-_]+)([a-zA-Z0-9\/\*\-\_\?\&\;\%\=\.]*)/i",
            "https://www.youtube.com/embed/$2",
            $url
        );
        $preview = '<div class="ratio ratio-16x9" style="width: 250px;">
                        <iframe src="' . $embedUrl . '" 
                                title="' . htmlspecialchars($video['title']) . '" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    </div>';
    } else {
        $preview = '<span class="badge bg-secondary">No Media</span>';
    }

    $videoList[] = [
        'id' => $video['id'],
        'title' => htmlspecialchars($video['title']),
        'description' => substr(strip_tags($video['description']), 0, 100) . '...',
        'preview' => $preview,
        'upload_date' => date('d M Y H:i', strtotime($video['upload_date'])),
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'data' => $videoList
]);
