<?php
/**
 * FILE: public/news.php
 * FUNGSI: Menampilkan Daftar Berita (News List)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'News & Updates - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// QUERY AMBIL DATA BERITA
$query = "SELECT id, title, content, image_name, publish_date 
          FROM news 
          WHERE is_publish = TRUE 
          ORDER BY publish_date DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$news_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        :root {
            --primary-color: #3967F8;
            --primary-light: #5a7ee0;
            --primary-dark: #2d4aa8;
            --accent-color: #ff6b35;
            --text-primary: #1a1a1a;
            --text-secondary: #666666;
            --text-light: #f5f7fa;
            --text-gradient: linear-gradient(to bottom, #ffffff 0%, #cfe0ff 55%, #6f8fff 100%);
            --bg-light: #f5f7fa;
            --border-color: #3967F880;
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        /* HEADER HERO (Konsisten dengan halaman lain) */
        .news-hero {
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

        /* CARD STYLE */
        .news-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(57, 103, 248, 0.15);
        }

        .news-card img {
            height: 220px;
            object-fit: cover;
            width: 100%;
        }

        .news-date {
            font-size: 0.85rem;
            color: #6b7280;
            margin-bottom: 8px;
            display: block;
        }

        .news-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.4;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-excerpt {
            font-size: 0.95rem;
            color: var(--text-secondary);
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-read-more {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .btn-read-more:hover {
            color: var(--primary-dark);
            transform: translateX(5px);
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="news-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="badge-hero">News & Updates</span>
            <h1 class="display-5 fw-bold mb-3">Latest News</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <p class="lead opacity-75" style="font-size: 1.1rem;">
                        Latest information about activities, research, and achievements of InLET Laboratory.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="row g-4">
                <?php if (count($news_list) > 0): ?>
                    <?php foreach ($news_list as $news): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="news-card">
                                <?php
                                    // Cek Gambar
                                    if (!empty($news['image_name'])) {
                                        // Asumsi folder gambar berita ada di assets/images/news/
                                        $img_src = BASE_URL . 'uploads/news/' . $news['image_name'];
                                    } else {
                                        // Placeholder jika tidak ada gambar
                                        $img_src = 'https://placehold.co/600x400?text=No+Image';
                                    }
                                    
                                    // Format Tanggal
                                    $date = date('d F Y', strtotime($news['publish_date']));
                                    
                                    // Potong isi berita
                                    $excerpt = substr(strip_tags($news['content']), 0, 100) . '...';
                                ?>
                                
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                
                                <div class="card-body p-4 d-flex flex-column">
                                    <span class="news-date">
                                        <i class="bi bi-calendar3 me-2"></i> <?php echo $date; ?>
                                    </span>
                                    
                                    <h5 class="news-title">
                                        <?php echo htmlspecialchars($news['title']); ?>
                                    </h5>
                                    
                                    <p class="news-excerpt">
                                        <?php echo htmlspecialchars($excerpt); ?>
                                    </p>
                                    
                                    <div class="mt-auto">
                                        <a href="news_detail.php?id=<?php echo $news['id']; ?>" class="btn-                 Read More <i class="bi bi-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted"> No news has been published yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>
</html>