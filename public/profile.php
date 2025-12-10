<?php

/**
 * FILE: public/profile.php
 * FUNGSI: Halaman Profile (Fixed Fonts & Alignment)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Profile - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// --- 1. AMBIL DATA PROFILE ---
$query_desc = "SELECT content_title, content_description FROM about_content WHERE content_key = 'Description Profile' LIMIT 1";
$stmt_desc = $db->prepare($query_desc);
$stmt_desc->execute();
$profile_data = $stmt_desc->fetch(PDO::FETCH_ASSOC) ?: ['content_title' => 'Our Profile', 'content_description' => 'Data profil belum tersedia.'];

// --- 2. VISION ---
$query_vision = "SELECT content_description FROM about_content WHERE content_key = 'Vision'";
$stmt_vision = $db->prepare($query_vision);
$stmt_vision->execute();
$vision_data = $stmt_vision->fetch(PDO::FETCH_ASSOC);

// --- 3. MISSION ---
$query_mission = "SELECT content_description FROM about_content WHERE content_key = 'Mission' ORDER BY id_content ASC";
$stmt_mission = $db->prepare($query_mission);
$stmt_mission->execute();
$missions = $stmt_mission->fetchAll(PDO::FETCH_ASSOC);

// --- 4. PILLARS ---
$query_pilar = "SELECT title, description, icon_image FROM pilar ORDER BY id ASC";
$stmt_pilar = $db->prepare($query_pilar);
$stmt_pilar->execute();
$pillars = $stmt_pilar->fetchAll(PDO::FETCH_ASSOC);

// --- 5. STRUCTURE ---
$query_struct = "SELECT content_description, image_path FROM about_content WHERE content_key = 'Organization_Structure'";
$stmt_struct = $db->prepare($query_struct);
$stmt_struct->execute();
$structure_data = $stmt_struct->fetch(PDO::FETCH_ASSOC);

// --- 6. STAFF ---
$query_all_staff = "SELECT id, name, position, profile_image FROM staff ORDER BY id ASC";
$stmt_all_staff = $db->prepare($query_all_staff);
$stmt_all_staff->execute();
$team_members = $stmt_all_staff->fetchAll(PDO::FETCH_ASSOC);

// --- 7. NEWS (TERBARU) ---
$query_news = "SELECT id, title, content, image_name, publish_date FROM news WHERE is_publish = TRUE ORDER BY publish_date DESC LIMIT 3";
$stmt_news = $db->prepare($query_news);
$stmt_news->execute();
$latest_news = $stmt_news->fetchAll(PDO::FETCH_ASSOC);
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
            --text-light: #f5f7fa;
            --bg-light: #f5f7fa;
        }

        /* HERO & GENERAL */
        .profile-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 8rem;
            padding-bottom: 5rem;
        }

        .badge-profile {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 8px 24px;
            border-radius: 50px;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
            color: var(--text-light);
        }

        .section-title-blue {
            color: var(--primary-color);
            font-weight: 800;
        }

        .mission-badge {
            background-color: var(--primary-color);
            color: var(--text-light);
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            flex-shrink: 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* --- PILLAR STYLE (UPDATED FONT SIZES) --- */
        .pillar-col {
            transition: width 0.5s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .pillar-box {
            position: relative;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            height: 350px;
            transition: all 0.3s ease;
        }

        .pillar-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(57, 103, 248, 0.15);
        }

        .pillar-body {
            position: absolute;
            top: 0;
            left: 80px;
            right: 0;
            bottom: 0;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            opacity: 0;
            transform: translateX(20px);
            transition: all 0.5s ease 0.2s;
        }

        .pillar-box.active .pillar-body {
            opacity: 1;
            transform: translateX(0);
        }

        /* Font Pilar dikecilkan sedikit */
        .pillar-desc {
            font-size: 1rem;
            /* Dikecilkan dari 1.1rem */
            line-height: 1.6;
            color: #555;
            max-width: 900px;
            max-height: 200px;
            overflow-y: auto;
            padding-right: 15px;
        }

        .pillar-desc::-webkit-scrollbar {
            width: 6px;
        }

        .pillar-desc::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .pillar-desc::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .pillar-lid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            z-index: 10;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: width 0.6s cubic-bezier(0.25, 1, 0.5, 1);
        }

        .pillar-box.active .pillar-lid {
            width: 80px;
            border-radius: 20px 0 0 20px;
            cursor: default;
        }

        .lid-content {
            text-align: center;
            padding: 20px;
            transition: opacity 0.3s ease;
            width: 100%;
        }

        .pillar-box.active .lid-content {
            opacity: 0;
            pointer-events: none;
            position: absolute;
        }

        .lid-icon {
            height: 100px;
            /* Logo dikecilkan dikit */
            width: auto;
            object-fit: contain;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.2));
        }

        /* JUDUL PILAR DIKECILKAN AGAR TIDAK WRAPPING/TURUN BARIS */
        .lid-title {
            font-size: 1.25rem;
            /* Dikecilkan dari 1.5rem */
            font-weight: 700;
            color: white;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .spine-title {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-90deg);
            white-space: nowrap;
            font-size: 1.1rem;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.9);
            letter-spacing: 2px;
            text-transform: uppercase;
            opacity: 0;
            transition: opacity 0.5s ease 0.3s;
        }

        .pillar-box.active .spine-title {
            opacity: 1;
        }

        .btn-close-pillar {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #f0f0f0;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 5;
            opacity: 0;
            transform: scale(0);
        }

        .pillar-box.active .btn-close-pillar {
            opacity: 1;
            transform: scale(1);
        }

        /* STAFF CARD */
        .staff-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            height: 100%;
        }

        .staff-card:hover {
            transform: translateY(-10px);
        }

        .staff-img-wrapper {
            width: 140px;
            height: 140px;
            margin: 0 auto 20px auto;
            border-radius: 50%;
            background-color: var(--primary-color);
            overflow: hidden;
        }

        .staff-img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .staff-name {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .staff-role {
            font-size: 0.75rem;
            color: #666;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
            display: block;
        }

        .btn-staff {
            background: #fff;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            border-radius: 50px;
            padding: 8px 24px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-staff:hover {
            background: var(--primary-color);
            color: #fff;
        }

        /* --- NEWS CARD STYLE (UPDATED: FONT KECIL & RATA) --- */
        .news-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(57, 103, 248, 0.15);
        }

        .news-card img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }

        .news-card-body {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .news-date {
            font-size: 0.75rem;
            color: #888;
            margin-bottom: 8px;
            font-weight: 500;
            text-transform: uppercase;
        }

        /* UPDATE: Font Judul Berita Dikecilkan */
        .news-title {
            font-size: 1.1rem;
            /* Sebelumnya 1.25rem */
            font-weight: 700;
            color: #1a1a1a;
            line-height: 1.4;
            margin-bottom: 10px;

            /* SAKTI: Paksa maksimal 2 baris, sisanya titik-titik (...) */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 3.1rem;
            /* Jaga tinggi minimal biar rata walaupun cuma 1 baris */
        }

        /* UPDATE: Font Deskripsi Berita Dikecilkan */
        .news-excerpt {
            font-size: 0.9rem;
            /* Sebelumnya 0.95rem */
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;

            /* SAKTI: Paksa maksimal 3 baris */
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-read-more {
            margin-top: auto;
            /* Dorong tombol ke bawah */
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
            font-size: 0.85rem;
        }

        .btn-read-more:hover {
            color: #2d4aa8;
            transform: translateX(5px);
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="profile-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="badge-profile">Profile Laboratorium</span>
            <h1 class="display-4 fw-bold mb-3"><?php echo htmlspecialchars($profile_data['content_title']); ?></h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <p class="lead text-light opacity-75">Empowering the future of education through data-driven research.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <h2 class="display-6 section-title-blue mb-4">What is an InLET laboratory?</h2>
                    <div class="text-secondary lh-lg">
                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($profile_data['content_description'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="display-6 section-title-blue mb-3">Vision</h2>
                    <p class="lead text-secondary"><?php echo $vision_data ? htmlspecialchars($vision_data['content_description']) : "Visi belum tersedia."; ?></p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="display-6 section-title-blue mb-4 text-center">Mission</h2>
                    <div class="d-flex flex-column gap-4">
                        <?php if (count($missions) > 0): $no = 1;
                            foreach ($missions as $misi): ?>
                                <div class="d-flex align-items-start gap-3">
                                    <div class="mission-badge"><?php echo $no++; ?></div>
                                    <div class="mission-text pt-2"><?php echo htmlspecialchars($misi['content_description']); ?></div>
                                </div>
                            <?php endforeach;
                        else: ?>
                            <p class="text-center text-muted">Mission data not yet available.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="display-6 section-title-blue fw-bold">Our Research Road Map</h2>
                <p class="text-muted">Research direction and strategy that we will implement in the laboratory.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-lg p-4 text-center">
                        <?php 
                            // Nama file gambar road map
                            $roadmap_img_filename = 'research-roadmap.png'; // Asumsi nama file
                            $roadmap_img_src = BASE_URL . 'uploads/about_content/' . $roadmap_img_filename;
                        ?>
                        
                        <img src="<?php echo $roadmap_img_src; ?>" 
                             alt="Research Road Map" 
                             class="img-fluid rounded" 
                             style="max-height: 600px; object-fit: contain;">
                             
                        <p class="mt-4 text-secondary text-start">
                            We are aiming to build a complete Support system based on the learning behavior of the students. Start from the Learning application, Learning analytics, Multi Modal Learning Analytics, AI in Education, Adaptive Support System, Gamification, and Management Learning Monitoring System.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 mb-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 section-title-blue fw-bold">Pillars</h2>
                <p class="text-muted">Core technology that supports our research</p>
            </div>
            <div class="row g-4 justify-content-center" id="pillarContainer">
                <?php if (count($pillars) > 0): foreach ($pillars as $index => $pillar): ?>
                        <div class="col-md-6 col-lg-3 pillar-col" id="col-pillar-<?php echo $index; ?>">
                            <div class="pillar-box" id="box-pillar-<?php echo $index; ?>" onclick="togglePillar(<?php echo $index; ?>)">
                                <div class="pillar-body">
                                    <h3 class="fw-bold text-primary mb-3"><?php echo htmlspecialchars($pillar['title']); ?></h3>
                                    <div class="pillar-desc">
                                        <?php echo htmlspecialchars($pillar['description']); ?>
                                    </div>
                                    <button class="btn-close-pillar" onclick="event.stopPropagation(); togglePillar(<?php echo $index; ?>)">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                                <div class="pillar-lid">
                                    <div class="lid-content">
                                        <?php if (!empty($pillar['icon_image'])): ?>
                                            <img src="<?php echo BASE_URL; ?>uploads/pilar/<?php echo htmlspecialchars($pillar['icon_image']); ?>" alt="Icon" class="lid-icon">
                                        <?php else: ?>
                                            <i class="bi bi-stars" style="font-size: 5rem; color: white; margin-bottom: 20px;"></i>
                                        <?php endif; ?>
                                        <h4 class="lid-title"><?php echo htmlspecialchars($pillar['title']); ?></h4>
                                        <div class="mt-2 text-white-50 small border border-white rounded-pill px-3 py-1 d-inline-block">
                                            <i class="bi bi-arrows-expand"></i> Tap to Expand
                                        </div>
                                    </div>
                                    <div class="spine-title"><?php echo htmlspecialchars($pillar['title']); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                else: ?>
                    <p class="text-center text-muted">Pillar data not yet available.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-5 mb-5 overflow-hidden">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 section-title-blue fw-bold">Organizational Structure</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <?php 
                            // UBAH: Cek 'image_path', bukan 'content_description'
                            if ($structure_data && !empty($structure_data['image_path'])) {
                                
                                // UBAH: Ambil nama file dari kolom 'image_path'
                                $img_filename = $structure_data['image_path'];
                                
                                // UBAH: Tambahkan slash (/) setelah about_content
                                $struct_img_src = BASE_URL . 'uploads/about_content/' . $img_filename;
                                
                                // UBAH: Tambahkan style width: 100% agar gambar besar
                                echo '<img src="' . $struct_img_src . '" alt="Struktur Organisasi" class="img-fluid rounded" style="width: 100%; height: auto;">';
                            } else {
                                echo '<div class="alert alert-warning">Gambar struktur organisasi belum tersedia.</div>';
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="display-6 section-title-blue fw-bold">Our Team</h2>
            </div>
            <div class="row g-4 justify-content-center">
                <?php if (count($team_members) > 0): foreach ($team_members as $member): ?>
                        <div class="col-md-6 col-lg-3">
                            <div class="staff-card">
                                <div class="staff-img-wrapper">
                                    <?php $img_src = !empty($member['profile_image']) ? BASE_URL . 'uploads/staff/' . htmlspecialchars($member['profile_image']) : 'https://ui-avatars.com/api/?name=' . urlencode($member['name']) . '&background=random&size=200&color=fff'; ?>
                                    <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                                </div>
                                <span class="staff-role"><?php echo htmlspecialchars($member['position']); ?></span>
                                <h5 class="staff-name"><?php echo htmlspecialchars($member['name']); ?></h5>
                                <a href="staff_detail.php?id=<?php echo $member['id']; ?>" class="btn-staff">Show Profile</a>
                            </div>
                        </div>
                    <?php endforeach;
                else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">Team member data not yet available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="display-6 section-title-blue fw-bold">Latest News</h2>
                <p class="text-muted">Latest news from the Laboratory</p>
            </div>
            <div class="row g-4 justify-content-center">
                <?php if (count($latest_news) > 0): foreach ($latest_news as $news): ?>
                        <div class="col-md-6 col-lg-4 d-flex align-items-stretch">
                            <div class="news-card w-100">
                                <?php
                                $news_img = !empty($news['image_name']) ? BASE_URL . 'uploads/news/' . $news['image_name'] : 'https://placehold.co/600x400?text=No+Image';
                                $date = date('F d, Y', strtotime($news['publish_date']));
                                $excerpt = substr(strip_tags($news['content']), 0, 100) . '...';
                                ?>
                                <img src="<?php echo $news_img; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                <div class="news-card-body">
                                    <span class="news-date"><i class="bi bi-calendar3 me-1"></i> <?php echo $date; ?></span>
                                    <h5 class="news-title"><?php echo htmlspecialchars($news['title']); ?></h5>
                                    <p class="news-excerpt"><?php echo htmlspecialchars($excerpt); ?></p>
                                    <a href="news_detail.php?id=<?php echo $news['id']; ?>" class="btn-read-more">Read More <i class="bi bi-arrow-right ms-2"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                else: ?>
                    <div class="col-12 text-center">
                        <p class="text-muted">No latest news available.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/js/main.js">
        function togglePillar(index) {
            const col = document.getElementById('col-pillar-' + index);
            const box = document.getElementById('box-pillar-' + index);
            const isOpen = box.classList.contains('active');

            if (isOpen) {
                box.classList.remove('active');
                setTimeout(() => {
                    col.className = 'col-md-6 col-lg-3 pillar-col';
                }, 300);
            } else {
                col.className = 'col-12 pillar-col';
                setTimeout(() => {
                    box.classList.add('active');
                }, 50);
            }
        }
    </script>
</body>

</html>