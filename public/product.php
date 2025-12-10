<?php

/**
 * FILE: public/products.php
 * FUNGSI: Menampilkan Daftar Produk & Equipment (Font Deskripsi 15px)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Products & Equipments - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// AMBIL DATA
$query_prod = "SELECT * FROM products ORDER BY id DESC";
$stmt_prod = $db->prepare($query_prod);
$stmt_prod->execute();
$products = $stmt_prod->fetchAll(PDO::FETCH_ASSOC);

$query_equip = "SELECT * FROM equipments ORDER BY id DESC";
$stmt_equip = $db->prepare($query_equip);
$stmt_equip->execute();
$equipments = $stmt_equip->fetchAll(PDO::FETCH_ASSOC);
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

        /* HEADER HERO */
        .product-hero {
            /* Menggunakan variable gradient */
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
        .item-card {
            border-radius: 15px;
            overflow: hidden;
            position: relative;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 25px;
            text-decoration: none;
            transition: transform 0.3s ease, box-shadow 0.3s ease;

            /* GANTI: Menggunakan Variable Palette */
            background: linear-gradient(180deg, var(--primary-light) 0%, var(--primary-color) 100%);
        }

        .item-card-bg {
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .item-card::before {
            content: '';
            position: absolute;
            inset: 0;
            /* GANTI: Overlay menggunakan warna Primary yang sedikit transparan ke Dark */
            /* #3967F8 (Primary) approx -> rgba(57, 103, 248) */
            /* #2d4aa8 (Dark) approx -> rgba(45, 74, 168) */
            background: linear-gradient(to bottom, rgba(57, 103, 248, 0.3) 0%, rgba(45, 74, 168, 0.9) 100%);
            z-index: 1;
            transition: opacity 0.3s ease;
        }

        .item-content {
            position: relative;
            z-index: 2;
            color: var(--text-light);
            /* GANTI: Menggunakan var text-light */
        }

        .item-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1.3;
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

        .item-desc {
            font-size: 10px;
            /* Sesuai permintaan */
            opacity: 0.9;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            color: var(--text-light);
            /* Pastikan teks deskripsi juga ikut warna tema */
        }

        .item-card:hover {
            transform: translateY(-5px);
            /* Shadow menggunakan warna primary */
            box-shadow: 0 15px 30px rgba(57, 103, 248, 0.25);
        }

        .item-card:hover::before {
            /* Hover state: Sedikit lebih gelap menggunakan variable dark */
            background: linear-gradient(to bottom, rgba(57, 103, 248, 0.4) 0%, rgba(45, 74, 168, 0.95) 100%);
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="product-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="badge-hero">All Products & Equipments</span>
            <h1 class="display-5 fw-bold mb-3">Products & Equipments</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <p class="lead opacity-75" style="font-size: 1.1rem;">
                        Technology innovation and excellent research facilities developed and available at InLET Laboratory.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-4">

            <div class="mb-5">
                <div class="side-title-wrapper mb-4">
                    <h2 class="side-title">Software & Applications</h2>
                    <p class="text-muted m-0 small">Innovative applications for learning and research</p>
                </div>
                <div class="row g-4">
                    <?php if (count($products) > 0): ?>
                        <?php foreach ($products as $prod): ?>
                            <div class="col-lg-4 col-md-6">
                                <?php
                                $bg_style = "";
                                if (!empty($prod['image_name'])) {
                                    $img_url = BASE_URL . 'uploads/products/' . $prod['image_name'];
                                    $bg_style = "style=\"background-image: url('$img_url');\" class='item-card item-card-bg'";
                                } else {
                                    $bg_style = "class='item-card'";
                                }
                                $link = !empty($prod['product_link']) ? $prod['product_link'] : '#';
                                ?>
                                <a href="<?php echo $link; ?>" target="_blank" <?php echo $bg_style; ?>>
                                    <div class="item-content">
                                        <h3 class="item-title"><?php echo htmlspecialchars($prod['product_name']); ?></h3>
                                        <p class="item-desc">
                                            <?php echo htmlspecialchars($prod['description']); ?>
                                        </p>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <p class="text-muted">No product data available.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <div class="side-title-wrapper mb-4">
                    <h2 class="side-title">Lab Equipments</h2>
                    <p class="text-muted m-0 small">Research tools and facilities available for use</p>
                </div>
                <div class="row g-4">
                    <?php if (count($equipments) > 0): ?>
                        <?php foreach ($equipments as $tool): ?>
                            <div class="col-lg-4 col-md-6">
                                <?php
                                $bg_style = "";
                                if (!empty($tool['image_name'])) {
                                    $img_url = BASE_URL . 'uploads/equipments/' . $tool['image_name'];
                                    $bg_style = "style=\"background-image: url('$img_url');\" class='item-card item-card-bg'";
                                } else {
                                    $bg_style = "class='item-card'";
                                }
                                ?>
                                <div <?php echo $bg_style; ?>>
                                    <div class="item-content">
                                        <h3 class="item-title"><?php echo htmlspecialchars($tool['equipment_name']); ?></h3>
                                        <p class="item-desc">
                                            <?php echo htmlspecialchars($tool['description']); ?>
                                        </p>
                                        <span class="badge bg-light text-primary mt-2 rounded-pill px-3 py-2 small">
                                            <?php echo htmlspecialchars($tool['condition']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <p class="text-muted">No equipment data available.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>

</html>