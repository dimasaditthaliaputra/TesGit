<?php
/**
 * FILE: public/gallery.php
 * FUNGSI: Menampilkan Galeri Foto & Video
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Gallery - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// AMBIL DATA GALLERY
$sql = "SELECT id, title, media_name, upload_date, media_type 
        FROM gallery 
        ORDER BY upload_date DESC";
$stmt = $db->prepare($sql);
$stmt->execute();
$gallery_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        /* HEADER HERO */
        .gallery-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 8rem;
            padding-bottom: 5rem;
            position: relative;
            overflow: hidden;
        }
        
        .badge-hero {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
            color: var(--text-light);
        }

        /* CAROUSEL UTAMA */
        .carousel-item img {
            height: 500px;
            object-fit: cover;
            border-radius: 15px;
        }

        .carousel-caption-custom {
            background: rgba(37, 99, 235, 0.85); /* Biru Transparan */
            padding: 15px 25px;
            border-radius: 12px;
            bottom: 30px;
            max-width: 80%;
            margin: 0 auto;
            backdrop-filter: blur(5px);
        }

        /* GALLERY GRID */
        .gallery-item {
            cursor: pointer;
            overflow: hidden;
            border-radius: 12px;
            position: relative;
            aspect-ratio: 4/3; /* Agar kotak seragam */
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .gallery-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover .gallery-img {
            transform: scale(1.05); /* Zoom in dikit pas hover */
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
            display: flex;
            align-items: flex-end;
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
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        /* MODAL */
        .modal-content {
            background-color: transparent;
            border: none;
        }
        .modal-img-container {
            position: relative;
            background: black;
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="gallery-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="badge-hero">Our Gallery</span>
            <h1 class="display-5 fw-bold mb-3">Activities & Events</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <p class="lead opacity-75" style="font-size: 1.1rem;">
                        Dokumentasi kegiatan dan momen berharga di Laboratorium InLET.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <?php if (count($gallery_list) > 0): ?>
    <section class="py-5 bg-white">
        <div class="container">
            <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                
                <div class="carousel-indicators">
                    <?php foreach ($gallery_list as $i => $item): ?>
                        <button type="button" data-bs-target="#galleryCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i == 0 ? 'active' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
                    <?php endforeach; ?>
                </div>

                <div class="carousel-inner">
                    <?php foreach ($gallery_list as $i => $item): 
                        // Path Gambar
                        $imgSrc = !empty($item['media_name']) 
                            ? BASE_URL . "assets/images/gallery/" . $item['media_name'] 
                            : "https://placehold.co/800x500?text=No+Image";
                    ?>
                    <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                        <img src="<?= $imgSrc ?>" class="d-block w-100" alt="<?= htmlspecialchars($item['title']) ?>">
                        <div class="carousel-caption d-none d-md-block carousel-caption-custom">
                            <h5 class="fw-bold m-0"><?= htmlspecialchars($item['title']) ?></h5>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <?php foreach ($gallery_list as $index => $item): 
                    $imgSrc = !empty($item['media_name']) 
                        ? BASE_URL . "assets/images/gallery/" . $item['media_name'] 
                        : "https://placehold.co/400x300?text=No+Image";
                ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" onclick="openModal(<?= $index ?>)">
                        <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="gallery-img">
                        <div class="gallery-overlay">
                            <span class="overlay-title"><?= htmlspecialchars($item['title']) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0 modal-img-container">
                    
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>

                    <div id="modalCarousel" class="carousel slide">
                        <div class="carousel-inner">
                            <?php foreach ($gallery_list as $i => $item): 
                                $imgSrc = !empty($item['media_name']) 
                                    ? BASE_URL . "assets/images/gallery/" . $item['media_name'] 
                                    : "https://placehold.co/800x600?text=No+Image";
                            ?>
                            <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                                <img src="<?= $imgSrc ?>" class="d-block w-100" style="max-height: 80vh; object-fit: contain;">
                                <div class="bg-dark text-white p-3 text-center">
                                    <h5 class="m-0"><?= htmlspecialchars($item['title']) ?></h5>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#modalCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#modalCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?= BASE_URL ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function openModal(index) {
            var myCarousel = document.getElementById('modalCarousel');
            var carousel = bootstrap.Carousel.getOrCreateInstance(myCarousel);
            carousel.to(index);
        }
    </script>

</body>
</html>