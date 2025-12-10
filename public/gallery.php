<?php

/**
 * FILE: public/gallery.php
 * FUNGSI: Menampilkan Galeri KHUSUS FOTO (Video Dihapus Total)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Gallery - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// --- PERUBAHAN 1: QUERY SQL ---
// Kita tambahkan "WHERE media_type = 'photo'"
// Jadi PHP otomatis menolak data video dari awal.
$sql = "SELECT id, title, description, image_name, upload_date 
        FROM gallery 
        WHERE media_type = 'photo' 
        ORDER BY upload_date DESC";
$stmt = $db->prepare($sql);
$stmt->execute();
$gallery_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fungsi helper sederhana (langsung ambil gambar)
function getMediaSource($item)
{
    return !empty($item['image_name'])
        ? BASE_URL . "uploads/gallery/" . $item['image_name'] 
        : "https://placehold.co/600x400?text=No+Image";
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>assets/logo/logo.svg">

    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">

    <style>
        .gallery-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 8rem;
            padding-bottom: 5rem;
        }

        .gallery-item {
            cursor: pointer;
            overflow: hidden;
            border-radius: 12px;
            position: relative;
            aspect-ratio: 4/3;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover .gallery-img {
            transform: scale(1.05);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, transparent 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .overlay-title {
            color: white;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .badge-hero {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
            color: white;
        }

        .side-title-wrapper {
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
            padding-left: 1.5rem;
        }

        .side-title {
            font-weight: 800;
            color: #333;
            margin-bottom: 0.2rem;
        }

        
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="gallery-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="badge-hero">Laboratory Documentation</span>
            <h1 class="display-5 fw-bold mb-3">Our Gallery</h1>
            <p class="lead opacity-75">Documentation of activities and valuable moments at InLET Laboratory.</p>
        </div>
    </section>

    <?php if (count($gallery_list) > 0): ?>
        
        <section class="py-5 bg-light">
            <div class="container">

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="side-title-wrapper">
                            <h2 class="side-title">Highlights</h2>
                            <p class="text-muted m-0">Our latest activity highlights</p>
                        </div>
                    </div>
                </div>

                <div id="galleryCarousel" class="carousel slide rounded-4 overflow-hidden shadow-lg" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                        $carousel_items = array_slice($gallery_list, 0, 5); 
                        foreach ($carousel_items as $i => $item):
                            $imgSrc = getMediaSource($item);
                        ?>
                            <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                                <img src="<?= $imgSrc ?>" class="d-block w-100" style="height: 500px; object-fit: cover;" alt="<?= htmlspecialchars($item['title']) ?>">
                                <div class="carousel-caption d-none d-md-block p-4" style="background: rgba(0,0,0,0.6); border-radius: 15px;">
                                    <h5 class="fw-bold m-0"><?= htmlspecialchars($item['title']) ?></h5>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                    <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                </div>
            </div>
        </section>

        <section class="py-5 bg-white">
            <div class="container">
                
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="side-title-wrapper">
                            <h2 class="side-title">All Photos</h2>
                            <p class="text-muted m-0">Complete documentation archive</p>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <?php foreach ($gallery_list as $index => $item):
                        $imgSrc = getMediaSource($item);
                    ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" onclick="openModal(<?= $index ?>)">
                                <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="gallery-img">
                                
                                <div class="gallery-overlay">
                                    <span class="overlay-title"><?= htmlspecialchars($item['title']) ?></span>
                                    <small class="text-white-50"><?= date('d M Y', strtotime($item['upload_date'])) ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

    <?php endif; ?>

    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative">
                    <button type="button" 
                        class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                        style="z-index: 9999; cursor: pointer; width: 2rem; height: 2rem; background-color: rgba(0,0,0,0.5); border-radius: 50%; padding: 0.5rem;" 
                        data-bs-dismiss="modal" 
                        aria-label="Close">
                    </button>
                    <div id="modalCarousel" class="carousel slide">
                        <div class="carousel-inner">
                            <?php foreach ($gallery_list as $i => $item):
                                $imgSrc = getMediaSource($item);
                            ?>
                                <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                                    <div class="d-flex justify-content-center align-items-center bg-black" style="min-height: 80vh;">
                                        <img src="<?= $imgSrc ?>" class="img-fluid" style="max-height: 80vh;" alt="<?= htmlspecialchars($item['title']) ?>">
                                    </div>
                                    <div class="text-center py-3 bg-dark text-white">
                                        <h5 class="m-0"><?= htmlspecialchars($item['title']) ?></h5>
                                        <p class="small text-white-50 m-0"><?= htmlspecialchars($item['description']) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#modalCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                        <button class="carousel-control-next" type="button" data-bs-target="#modalCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js">
        function openModal(index) {
            var myCarousel = document.getElementById('modalCarousel');
            var carousel = bootstrap.Carousel.getOrCreateInstance(myCarousel);
            carousel.to(index);
        }
    </script>
</body>

</html>