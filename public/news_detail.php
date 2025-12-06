<?php
/**
 * FILE: public/NewsDetail.php
 * FUNGSI: Menampilkan Detail Berita Lengkap
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

// Validasi ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header("Location: news.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Query Ambil Detail Berita
$query = "SELECT * FROM news WHERE id = :id AND is_publish = TRUE";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id);
$stmt->execute();
$news = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika berita tidak ditemukan
if (!$news) {
    die("<div style='text-align:center; padding:50px;'><h2>Berita Tidak Ditemukan</h2><a href='news.php'>Kembali ke News</a></div>");
}

$page_title = htmlspecialchars($news['title']) . " - Lab InLET";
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
        .detail-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 8rem;
            padding-bottom: 4rem;
        }

        .meta-info {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-top: 10px;
        }

        /* CONTENT STYLE */
        .news-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: #374151; /* Abu gelap biar enak dibaca */
            text-align: justify;
        }

        .news-image-wrapper {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .news-image-wrapper img {
            width: 100%;
            height: auto;
            display: block;
        }

        .btn-back {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 50px;
            padding: 10px 25px;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: var(--primary-color);
            color: white;
            transform: translateX(-5px);
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="detail-hero text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="display-5 fw-bold mb-3">
                        <?php echo htmlspecialchars($news['title']); ?>
                    </h1>
                    <div class="meta-info">
                        <i class="bi bi-calendar3 me-2"></i> 
                        <?php echo date('d F Y', strtotime($news['publish_date'])); ?>
                        <span class="mx-2">|</span>
                        <i class="bi bi-person me-2"></i> Admin
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container" style="max-width: 900px;">
            
            <?php if (!empty($news['image_name'])): ?>
            <div class="news-image-wrapper">
                <img src="<?php echo BASE_URL . 'assets/images/news/' . $news['image_name']; ?>" 
                     alt="<?php echo htmlspecialchars($news['title']); ?>">
            </div>
            <?php endif; ?>

            <div class="news-content mb-5">
                <?php echo nl2br(htmlspecialchars($news['content'])); ?>
            </div>

            <div class="border-top pt-4">
                <a href="news.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Back to News
                </a>
            </div>

        </div>
    </section>
    
    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>