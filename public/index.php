<?php
/**
 * FILE: public/index.php
 * FUNGSI: Landing page homepage
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Laboratorium InLET';

// Get data untuk homepage
$database = new Database();
$db = $database->getConnection();

// Get latest news
$stmt = $db->query("SELECT * FROM news ORDER BY publish_date DESC LIMIT 3");
$latest_news = $stmt->fetchAll();

// Get staff
$stmt = $db->query("SELECT * FROM staff");
$staff_list = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>assets/logo/logo.svg">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
</head>
<body>
    <?php
        
        include __DIR__ . '/../includes/navbar.php';

        include __DIR__ . '/content.php';
        
        include __DIR__ . '/../includes/footer.php';
    ?>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>

    <script>
        let currentSlide = 0;
        const totalSlides = document.querySelectorAll('.carousel-wrapper .carousel-item').length / 3;  // Jumlah slide berdasarkan 3 item per slide
        const carouselWrapper = document.querySelector('.carousel-wrapper');

        function nextSlide() {
            // Geser ke slide berikutnya
            currentSlide = (currentSlide + 1) % totalSlides;
            updateSlidePosition();
        }

        function previousSlide() {
            // Geser ke slide sebelumnya
            currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
            updateSlidePosition();
        }

        function updateSlidePosition() {
            const offset = -(currentSlide * 100) / 3;  // Menghitung offset berdasarkan slide saat ini
            carouselWrapper.style.transform = `translateX(${offset}%)`;
        }
    </script>
</body>
</html>