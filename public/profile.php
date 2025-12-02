<?php
/**
 * FILE: public/profile.php
 * FUNGSI: Halaman Profile (Bersih, Tanpa Duplikat, All-in-One)
 */

// --- 1. SETUP & KONEKSI DATABASE ---
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Profile - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// --- 2. LOGIKA: AMBIL DATA DARI DATABASE ---

// A. Ambil Deskripsi Profil
$query_desc = "SELECT content_title, content_description FROM about_content WHERE content_key = 'description profile' LIMIT 1";
$stmt_desc = $db->prepare($query_desc);
$stmt_desc->execute();
$profile_data = $stmt_desc->fetch(PDO::FETCH_ASSOC);

// Default jika data kosong
if (!$profile_data) {
    $profile_data = [
        'content_title' => 'Our Profile',
        'content_description' => 'Data profil belum tersedia di database.'
    ];
}

// B. Ambil Visi
$query_vision = "SELECT content_description FROM about_content WHERE content_key = 'vision'";
$stmt_vision = $db->prepare($query_vision);
$stmt_vision->execute();
$vision_data = $stmt_vision->fetch(PDO::FETCH_ASSOC);

// C. Ambil Misi
$query_mission = "SELECT content_description FROM about_content WHERE content_key = 'mission' ORDER BY id_content ASC";
$stmt_mission = $db->prepare($query_mission);
$stmt_mission->execute();
$missions = $stmt_mission->fetchAll(PDO::FETCH_ASSOC);

// D. Ambil 4 Pilar
$query_pilar = "SELECT title, description, icon_image FROM pilar ORDER BY id ASC";
$stmt_pilar = $db->prepare($query_pilar);
$stmt_pilar->execute();
$pillars = $stmt_pilar->fetchAll(PDO::FETCH_ASSOC);

// E. AMBIL GAMBAR STRUKTUR ORGANISASI (Dari tabel about_content)
$query_struct = "SELECT content_description FROM about_content WHERE content_key = 'structure_organization'";
$stmt_struct = $db->prepare($query_struct);
$stmt_struct->execute();
$structure_data = $stmt_struct->fetch(PDO::FETCH_ASSOC);

// F. Ambil Semua Staff (Untuk Team Grid Gallery)
// (Sebenarnya bisa pakai variabel $all_staff tadi, tapi biar aman kita query ulang khusus grid)
$query_all_staff = "SELECT id, name, position, profile_image FROM staff ORDER BY id ASC";
$stmt_all_staff = $db->prepare($query_all_staff);
$stmt_all_staff->execute();
$team_members = $stmt_all_staff->fetchAll(PDO::FETCH_ASSOC);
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
        /* --- VARIABEL WARNA --- */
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


        /* =========================================
        STYLE HALAMAN PROFILE (Menggunakan Variable)
        ========================================= */

        /* --- 1. HEADER BIRU (Hero) --- */
        .profile-hero {
            /* Menggunakan Variable Gradient Primary */
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 6rem;
            padding-bottom: 6rem;
            position: relative;
            overflow: hidden;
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

        /* --- 2. VISI MISI (Kotak Angka) --- */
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

        .mission-text {
            font-size: 1.1rem;
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* --- 3. PILAR (Kotak Biru) --- */
        .pillar-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            border-radius: 20px;
            aspect-ratio: 1/1;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease;
            position: relative;
        }
        .pillar-card:hover { transform: translateY(-5px); }

        .star-icon {
            font-size: 5rem;
            background: linear-gradient(to bottom, #fbbf24, #d97706); /* Tetap kuning emas biar kontras */
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- 4. STRUKTUR ORGANISASI (TREE) --- */
        .org-tree ul { padding-top: 20px; position: relative; transition: all 0.5s; display: flex; justify-content: center; }
        .org-tree li { float: left; text-align: center; list-style-type: none; position: relative; padding: 20px 5px 0 5px; transition: all 0.5s; }

        /* Garis Tree (Tetap abu-abu netral agar rapi) */
        .org-tree li::before, .org-tree li::after { content: ''; position: absolute; top: 0; right: 50%; border-top: 2px solid #ccc; width: 50%; height: 20px; }
        .org-tree li::after { right: auto; left: 50%; border-left: 2px solid #ccc; }
        .org-tree li:only-child::after, .org-tree li:only-child::before { display: none; }
        .org-tree li:only-child { padding-top: 0; }
        .org-tree li:first-child::before, .org-tree li:last-child::after { border: 0 none; }
        .org-tree li:last-child::before { border-right: 2px solid #ccc; border-radius: 0 5px 0 0; }
        .org-tree li:first-child::after { border-radius: 5px 0 0 0; }
        .org-tree ul ul::before { content: ''; position: absolute; top: 0; left: 50%; border-left: 2px solid #ccc; width: 0; height: 20px; }

        /* Member Card di Tree */
        .member-card {
            border: 1px solid #ddd; padding: 15px; text-decoration: none; color: var(--text-secondary);
            display: inline-block; border-radius: 10px; background: #fff; transition: all 0.5s;
            min-width: 180px; max-width: 200px; box-shadow: var(--shadow); position: relative; z-index: 10;
        }
        .member-card:hover {
            background: var(--bg-light); 
            border-color: var(--primary-color);
            transform: translateY(-5px);
        }
        .member-card img {
            width: 80px; height: 80px; border-radius: 50%; object-fit: cover;
            border: 3px solid var(--primary-color); margin-bottom: 10px;
        }
        .member-name { font-weight: 700; color: var(--text-primary); display: block; margin-bottom: 5px; }
        .member-role { font-size: 0.85rem; color: var(--primary-color); font-weight: 600; text-transform: uppercase; }


        /* --- 5. TEAM GRID & TOMBOL --- */
        /* Tombol Explore More (Header) */
        .btn-explore {
            background-color: #ffffff;
            color: var(--primary-color);
            font-weight: 500;
            border: 6px solid rgba(255, 255, 255, 0.3);
            background-clip: padding-box;
            border-radius: 8px;
            padding: 10px 25px;
            transition: all 0.3s ease;
            display: inline-flex; align-items: center;
        }
        .btn-explore:hover {
            background-color: var(--bg-light);
            border-color: rgba(255, 255, 255, 0.5);
            color: var(--primary-dark);
            transform: translateY(-2px);
        }
        .btn-explore i { margin-left: 8px; transition: transform 0.3s ease; }
        .btn-explore:hover i { transform: translateX(5px); }

        /* Tombol Learn More */
        .btn-learn {
            background-color: transparent;
            color: var(--text-light);
            font-weight: 500;
            border: none; padding: 10px 20px;
            transition: all 0.3s ease;
            display: inline-flex; align-items: center;
        }
        .btn-learn:hover { color: #ffffff; transform: translateX(5px); }
        .btn-learn i { margin-left: 8px; }

        /* Staff Section Background */
        .staff-section {
            background-color: var(--bg-light);
        }

        /* Staff Card */
        .staff-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px 20px;
            text-align: center;
            border: 1px solid #f0f0f0;
            box-shadow: var(--shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .staff-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(57, 103, 248, 0.15); /* Shadow biru halus */
        }

        /* Foto Staff Bulat */
        .staff-img-wrapper {
            width: 140px; height: 140px;
            margin: 0 auto 20px auto;
            border-radius: 50%;
            
            /* Gunakan warna primary buat background */
            background-color: var(--primary-color);
            
            /* Border putih di dalam (Jarak antara foto dan ring) */
            box-shadow: inset 0 0 0 1px #ffffff;
            
            overflow: hidden; position: relative;
        }
        .staff-img-wrapper img {
            width: 100%; height: 100%;
            object-fit: cover; display: block;
            border: none; border-radius: 50%;
        }

        /* Teks Staff */
        .staff-role {
            font-size: 0.7rem; color: var(--text-secondary);
            text-transform: uppercase; letter-spacing: 1px;
            font-weight: 600; margin-bottom: 8px; display: block;
        }
        .staff-name {
            font-size: 1.1rem; font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 25px; line-height: 1.4; min-height: 3rem;
        }

        /* Tombol Show Profile (Plus Icon) */
        .btn-staff {
            /* Style Secondary: Putih Text Biru */
            background-color: #ffffff;
            color: var(--primary-color);
            border: 1px solid var(--border-color); /* Border transparan biru */
            border-radius: 50px;
            padding: 10px 28px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex; align-items: center; gap: 8px;
            box-shadow: var(--shadow);
        }

        .btn-staff:hover {
            background-color: var(--primary-color); /* Jadi Biru Solid */
            color: #ffffff; /* Teks Putih */
            border-color: var(--primary-color);
            box-shadow: 0 8px 15px rgba(57, 103, 248, 0.3);
            transform: translateY(-2px);
        }

        /* Tombol Show Profile (Pill Biru) */
        .btn-staff {
        /* 1. Tampilan Dasar (Secondary Style) */
        background-color: #ffffff;       /* Tetap Putih (Bukan var, biar kontras) */
        color: var(--primary-color);     /* Menggunakan Biru #3967F8 */
        border: 1px solid var(--border-color); /* Border transparan biru */
        
        /* 2. Bentuk & Ukuran */
        border-radius: 15px;
        padding: 10px 28px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        
        /* 3. Flexbox untuk Ikon di Kiri */
        display: inline-flex;
        align-items: center;
        gap: 8px;
        
        /* 4. Efek & Transisi */
        box-shadow: var(--shadow);       /* Menggunakan shadow standar */
        transition: all 0.3s ease;
    }

    /* Efek Hover (Saat mouse diarahkan) */
    .btn-staff:hover {
        background-color: var(--primary-color); /* Berubah jadi Biru Utama */
        color: #ffffff;                         /* Teks jadi Putih */
        border-color: var(--primary-color);
        
        transform: translateY(-3px);            /* Naik sedikit */
        box-shadow: 0 8px 20px rgba(57, 103, 248, 0.3); /* Shadow biru */
    }

    /* Ukuran Ikon Plus */
    .btn-staff i {
        font-size: 1rem;
        font-weight: bold;
    }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="profile-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="badge-profile">Profile Laboratorium</span>
            <h1 class="display-4 fw-bold mb-3">
                <?php echo htmlspecialchars($profile_data['content_title']); ?>
            </h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <p class="lead text-light opacity-75">
                        Memberdayakan masa depan pendidikan melalui riset berbasis data dan inovasi rekayasa pembelajaran.
                    </p>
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
                        <p class="mb-0">
                            <?php echo nl2br(htmlspecialchars($profile_data['content_description'])); ?>
                        </p>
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
                    <p class="lead text-secondary">
                        <?php echo $vision_data ? htmlspecialchars($vision_data['content_description']) : "Visi belum tersedia."; ?>
                    </p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="display-6 section-title-blue mb-4 text-center">Mission</h2>
                    <div class="d-flex flex-column gap-4">
                        <?php if (count($missions) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($missions as $misi): ?>
                                <div class="d-flex align-items-start gap-3">
                                    <div class="mission-badge"><?php echo $no++; ?></div>
                                    <div class="mission-text pt-2">
                                        <?php echo htmlspecialchars($misi['content_description']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-center text-muted">Data misi belum tersedia.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 mb-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 section-title-blue fw-bold">Core Pillars</h2>
                <p class="text-muted">Teknologi inti yang menopang riset kami</p>
            </div>
            <div class="row g-4 justify-content-center">
                <?php if (count($pillars) > 0): ?>
                    <?php foreach ($pillars as $pillar): ?>
                        <div class="col-md-3 col-sm-6">
                            <div class="pillar-card shadow-sm mb-3">
                                <?php if (!empty($pillar['icon_image'])): ?>
                                    <img src="<?php echo BASE_URL; ?>assets/images/pilar/<?php echo htmlspecialchars($pillar['icon_image']); ?>" 
                                         alt="<?php echo htmlspecialchars($pillar['title']); ?>" 
                                         class="img-fluid p-4">
                                <?php else: ?>
                                    <i class="bi bi-stars star-icon"></i>
                                <?php endif; ?>
                            </div>
                            <h5 class="text-center mt-3 fw-bold text-primary">
                                <?php echo htmlspecialchars($pillar['title']); ?>
                            </h5>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted">Data pilar belum tersedia.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="py-5 mb-5 overflow-hidden">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-6 section-title-blue fw-bold">Organizational Structure</h2>
                <p class="text-muted">Struktur Organisasi Laboratorium InLET</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm p-3 text-center">
                        <?php 
                            // Cek apakah data ditemukan dan tidak kosong
                            if ($structure_data && !empty($structure_data['content_description'])) {
                                // Nama file diambil dari database (kolom content_description)
                                $img_filename = $structure_data['content_description'];
                                $struct_img_src = BASE_URL . 'uploads/about_content/struktur_organisasi.png' . $img_filename;
                                
                                echo '<img src="' . $struct_img_src . '" alt="Struktur Organisasi" class="img-fluid rounded">';
                            } else {
                                echo '<div class="alert alert-warning">Gambar struktur organisasi belum tersedia.</div>';
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 staff-section">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-6 section-title-blue fw-bold">Our Team</h2>
            <p class="text-muted">Orang-orang hebat di balik Laboratorium InLET</p>
        </div>

        <div class="row g-4 justify-content-center">
            <?php if (isset($team_members) && count($team_members) > 0): ?>
                <?php foreach ($team_members as $member): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="staff-card">
                            
                            <div class="staff-img-wrapper">
                                <?php 
                                    // Cek apakah ada foto di database
                                    if (!empty($member['profile_image'])) {
                                        $img_src = BASE_URL . 'assets/images/staff/' . $member['profile_image'];
                                    } else {
                                        // Kalau tidak ada, pakai Avatar inisial nama
                                        $img_src = 'https://ui-avatars.com/api/?name=' . urlencode($member['name']) . '&background=random&size=200&color=fff';
                                    }
                                ?>
                                <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                            </div>

                            <span class="staff-role">
                                <?php echo htmlspecialchars($member['position']); ?>
                            </span>

                            <h5 class="staff-name">
                                <?php echo htmlspecialchars($member['name']); ?>
                            </h5>

                            <a href="staff_detail.php?id=<?php echo $member['id']; ?>" class="btn-staff">
                                <i class="bi bi-plus-lg" style="font-size: 0.8rem;"></i> Show Profile
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Data anggota tim belum tersedia.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    </section>
    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>