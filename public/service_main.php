<?php
/**
 * FILE: public/index.php
 * FUNGSI: Landing Page Utama (Menampilkan Daftar Ruangan)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Home - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// --- AMBIL DATA SEMUA RUANGAN DARI DATABASE ---
$query_rooms = "SELECT * FROM lab_rooms ORDER BY id_room ASC";
$stmt = $db->prepare($query_rooms);
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        /* HERO SECTION (Biru Gradasi) */
        .hero-section {
            background: linear-gradient(135deg, #007bff 0%, #4dabf7 100%);
            color: white;
            padding: 100px 0 80px;
            text-align: center;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            margin-bottom: 60px;
        }
        
        .hero-badge {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            padding: 8px 25px;
            border-radius: 50px;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 20px;
        }

        /* CARD STYLE (Agar mirip desain Kakak) */
        .room-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            height: 100%; /* Biar tinggi card sama rata */
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .card-img-wrapper {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .card-img-top {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .room-card:hover .card-img-top {
            transform: scale(1.05); /* Efek zoom dikit pas hover */
        }

        .card-body {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex-grow: 1; /* Isi ruang kosong */
        }

        .card-title {
            font-weight: 700;
            font-size: 1.1rem;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .card-text {
            color: #666;
            font-size: 0.9rem;
            flex-grow: 1; /* Dorong tombol ke bawah */
            margin-bottom: 20px;
        }

        /* TOMBOL SHOW MORE (Warna Oranye) */
        .btn-show-more {
            background-color: #f39c12; /* Warna Oranye */
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            border: none;
            align-self: flex-end; /* Tombol rata kanan */
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-show-more:hover {
            background-color: #d68910;
            color: white;
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="hero-section">
        <div class="container">
            <span class="hero-badge">Let's Make Creativity</span>
            <h1 class="display-4 fw-bold mb-3">Service</h1>
            <p class="lead opacity-75 mx-auto" style="max-width: 600px;">
                Daftar fasilitas laboratorium yang siap mendukung kegiatan akademik dan penelitian Anda.
            </p>
        </div>
    </section>

    <section class="container pb-5">
        
        <div class="mb-5 border-bottom pb-2">
            <h3 class="fw-bold text-primary text-uppercase">Laboratory Room</h3>
            <div style="width: 80px; height: 4px; background: #f39c12; border-radius: 2px;"></div>
        </div>

        <div class="row g-4">
            
            <?php if (count($rooms) > 0): ?>
                <?php foreach ($rooms as $row): ?>
                    <div class="col-md-6 col-lg-6">
                        <div class="room-card">
                            
                            <div class="card-img-wrapper">
                                <?php 
                                    $gambar = !empty($row['image_room']) ? BASE_URL . 'assets/images/rooms/' . $row['image_room'] : 'https://placehold.co/600x400?text=No+Image';
                                ?>
                                <img src="<?php echo $gambar; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['room_name']); ?>">
                            </div>

                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['room_name']); ?></h5>
                                
                                <p class="card-text">
                                    <i class="bi bi-geo-alt-fill text-primary"></i> <?php echo htmlspecialchars($row['location']); ?>
                                    <br>
                                    <small class="text-muted">Kapasitas: <?php echo $row['capacity']; ?> Orang</small>
                                </p>

                                <a href="service.php?room_id=<?php echo $row['id_room']; ?>" class="btn-show-more">
                                    Show More <i class="bi bi-chevron-double-right ms-1"></i>
                                </a>
                            </div>

                        </div>
                    </div>
                    <?php endforeach; ?>
            
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="mb-3 opacity-50">
                    <h5 class="text-muted">Belum ada data ruangan tersedia.</h5>
                </div>
            <?php endif; ?>

        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>