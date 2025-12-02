<?php
/**
 * FILE: public/profile_detail.php
 * FUNGSI: Menampilkan Detail Profil Dosen/Staff (FIXED)
 */

// 1. SETUP & KONEKSI DATABASE
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

// Validasi ID dari URL (Pastikan angka integer)
$id_staff = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Jika ID 0 atau kosong, kembalikan ke halaman profile utama
if ($id_staff === 0) {
    header("Location: profile.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

// --- 2. AMBIL DATA STAFF ---
$query = "SELECT * FROM staff WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id_staff);
$stmt->execute();
$staff = $stmt->fetch(PDO::FETCH_ASSOC);

// [PENTING] Cek apakah data staff ditemukan?
if (!$staff) {
    // Tampilkan pesan error user-friendly jika ID tidak ada di database
    die("
        <div style='font-family: sans-serif; text-align: center; padding: 50px;'>
            <h2 style='color: red;'>Data Staff Tidak Ditemukan</h2>
            <p>ID Staff dengan nomor <strong>" . htmlspecialchars($id_staff) . "</strong> tidak ada di database.</p>
            <a href='profile.php' style='background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Kembali ke Profile</a>
        </div>
    ");
}

// --- 3. AMBIL DATA PENDUKUNG (Sosmed, Pendidikan, Pilar) ---

// A. Social Media
$query_sosmed = "SELECT platform, url FROM staff_social_media WHERE staff_id = :id";
$stmt_sosmed = $db->prepare($query_sosmed);
$stmt_sosmed->bindParam(':id', $id_staff);
$stmt_sosmed->execute();
$socials = $stmt_sosmed->fetchAll(PDO::FETCH_ASSOC);

// B. Pendidikan
$query_edu = "SELECT degree, major, institution, year_end FROM staff_education WHERE staff_id = :id ORDER BY year_end DESC";
$stmt_edu = $db->prepare($query_edu);
$stmt_edu->bindParam(':id', $id_staff);
$stmt_edu->execute();
$educations = $stmt_edu->fetchAll(PDO::FETCH_ASSOC);

// C. Pilar / Expertise
$query_pilar = "SELECT p.title FROM pilar p 
                JOIN staff_pilars sp ON p.id = sp.pilar_id 
                WHERE sp.staff_id = :id";
$stmt_pilar = $db->prepare($query_pilar);
$stmt_pilar->bindParam(':id', $id_staff);
$stmt_pilar->execute();
$expertises = $stmt_pilar->fetchAll(PDO::FETCH_COLUMN); 

// D. SERTIFIKASI
$stmt_cert = $db->prepare("SELECT certificate_name, issuer, year FROM staff_certification WHERE staff_id = :id ORDER BY year DESC");
$stmt_cert->bindParam(':id', $id_staff);
$stmt_cert->execute();
$certifications = $stmt_cert->fetchAll(PDO::FETCH_ASSOC);

// E. MATA KULIAH
$stmt_course = $db->prepare("SELECT semester, course_name FROM staff_course WHERE staff_id = :id ORDER BY semester ASC");
$stmt_course->bindParam(':id', $id_staff);
$stmt_course->execute();
$courses = $stmt_course->fetchAll(PDO::FETCH_ASSOC);

// F. PUBLIKASI
$stmt_pub = $db->prepare("SELECT title, year, citations, url FROM staff_publications WHERE staff_id = :id ORDER BY year DESC");
$stmt_pub->bindParam(':id', $id_staff);
$stmt_pub->execute();
$publications = $stmt_pub->fetchAll(PDO::FETCH_ASSOC);

// Set Judul Halaman
$page_title = htmlspecialchars($staff['name']) . ' - Lab InLET';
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
        /* --- HEADER AREA --- */
        .detail-hero {
            /* Menggunakan gradasi dari Primary ke Primary Light */
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 8rem; /* Jarak untuk Navbar */
            padding-bottom: 4rem;
        }

        
        /* Foto Profil Besar */
        .detail-avatar {
            width: 200px;
            height: 200px;
            
            /* TAMBAHAN PENTING AGAR TIDAK GEPENG: */
            min-width: 200px;  /* Paksa lebar minimal */
            min-height: 200px; /* Paksa tinggi minimal */
            aspect-ratio: 1/1; /* Kunci rasio agar selalu kotak 1:1 */
            
            border-radius: 50%;
            border: 6px solid rgba(255, 255, 255, 0.3);
            object-fit: cover;
            background-color: #ffffff;
            
            /* Tambahan biar kalau broken image, teksnya rapi di tengah */
            display: flex; 
            align-items: center; 
            justify-content: center;
            color: #333; 
            font-size: 12px;
        }

        /* Badge/Pill Expertise */
        .expertise-badge {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: var(--text-light);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-right: 5px;
            margin-bottom: 5px;
            display: inline-block;
        }

        /* Tombol Sosmed (Putih) */
        .btn-social-white {
            background-color: #ffffff;
            color: var(--primary-color); /* Teks Biru Utama */
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-right: 8px;
            margin-bottom: 8px;
            display: inline-block;
        }
        
        .btn-social-white:hover {
            background-color: var(--bg-light); /* Background jadi agak abu dikit */
            transform: translateY(-2px);
            color: var(--primary-dark); /* Teks jadi Biru Gelap */
        }

        /* --- SIDEBAR INFORMASI (KIRI) --- */
        .sidebar-card {
            background-color: var(--primary-color); /* Biru Utama */
            color: var(--text-light);
            border-radius: 15px;
            padding: 30px;
            height: 100%;
            box-shadow: var(--shadow);
        }

        .info-label {
            font-size: 0.9rem;
            font-weight: 600;
            opacity: 0.9;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 400;
            margin-bottom: 20px;
            opacity: 0.8;
        }

        /* --- KONTEN KANAN (Bio & Edukasi) --- */
        .content-section h4 {
            color: var(--primary-color); /* Judul Biru Utama */
            font-weight: 700;
            margin-bottom: 20px;
            border-bottom: 2px solid #e5e7eb; /* Garis pemisah abu-abu halus */
            padding-bottom: 10px;
        }
        
        /* Tambahan: Text body agar konsisten */
        .content-section p {
            color: var(--text-secondary);
        }

        /* =========================================
        STYLE PUBLIKASI (GRID CARD)
        ========================================= */

        /* 1. Header Section Publikasi */
        .pub-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .btn-sinta {
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            background: transparent;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-sinta:hover {
            background: var(--primary-color);
            color: white;
        }

        /* 2. Filter Buttons (Visual Only) */
        .pub-filters {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .filter-btn {
            border: 1px solid #e5e7eb;
            background: white;
            color: var(--text-secondary);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .filter-btn.active, .filter-btn:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* 3. Card Publikasi */
        .pub-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
            position: relative;
        }

        .pub-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            transform: translateY(-5px);
        }

        /* Badge 'Most Cited' */
        .badge-most-cited {
            background-color: #fffbeb; /* Kuning muda */
            color: #d97706;            /* Kuning tua */
            border: 1px solid #fcd34d;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 15px;
            width: fit-content;
        }

        /* Judul Artikel */
        .pub-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color);
            line-height: 1.4;
            margin-bottom: 12px;
            
            /* Membatasi teks max 3 baris */
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Info Tahun & Sitasi */
        .pub-meta {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .citation-count {
            background: #f3f4f6;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            color: #374151;
        }

        /* Tombol Baca */
        .btn-read {
            display: block;
            width: 100%;
            text-align: center;
            padding: 10px 0;
            border: 1px solid var(--primary-color);
            border-radius: 8px;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            background: transparent;
        }

        .btn-read:hover {
            background-color: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="detail-hero">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-md-4 text-center text-md-start mb-4 mb-md-0">
                    <?php 
                        if (!empty($staff['profile_image'])) {
                            $img_src = BASE_URL . 'assets/images/staff/' . $staff['profile_image'];
                        } else {
                            $img_src = 'https://ui-avatars.com/api/?name=' . urlencode($staff['name']) . '&background=random&size=200';
                        }
                    ?>
                    <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($staff['name']); ?>" class="detail-avatar shadow">
                </div>

                <div class="col-md-8 text-center text-md-start">
                    <h1 class="fw-bold mb-2"><?php echo htmlspecialchars($staff['name']); ?></h1>
                    
                    <div class="mb-4">
                        <?php if (count($expertises) > 0): ?>
                            <?php foreach ($expertises as $exp): ?>
                                <span class="expertise-badge"><?php echo htmlspecialchars($exp); ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div>
                        <?php foreach ($socials as $sosmed): ?>
                            <a href="<?php echo htmlspecialchars($sosmed['url']); ?>" target="_blank" class="btn-social-white">
                                <?php echo ucfirst(htmlspecialchars($sosmed['platform'])); ?>
                            </a>
                        <?php endforeach; ?>
                        
                        <?php if (!empty($staff['email'])): ?>
                            <a href="mailto:<?php echo htmlspecialchars($staff['email']); ?>" class="btn-social-white">
                                Email
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">
            <div class="row g-5">
                
                <div class="col-lg-4">
                    <div class="sidebar-card shadow">
                        <div class="mb-4">
                            <div class="info-label">NIP</div>
                            <div class="info-value">
                                <?php echo !empty($staff['nip']) ? htmlspecialchars($staff['nip']) : '-'; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="info-label">NIDN</div>
                            <div class="info-value">
                                <?php echo !empty($staff['nidn']) ? htmlspecialchars($staff['nidn']) : '-'; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="info-label">Jabatan</div>
                            <div class="info-value">
                                <?php echo htmlspecialchars($staff['position']); ?>
                            </div>
                        </div>

                        <div class="mb-0">
                            <div class="info-label">Kontak</div>
                            <div class="info-value mb-1">Email</div>
                            <div style="font-size: 0.9rem; opacity: 0.8; word-break: break-all;">
                                <?php echo htmlspecialchars($staff['email']); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 content-section">
                    
                    <div class="mb-5">
                        <h4>Biography</h4>
                        <p class="text-secondary lh-lg">
                            <?php 
                                echo !empty($staff['bio']) 
                                    ? nl2br(htmlspecialchars($staff['bio'])) 
                                    : 'Belum ada informasi biografi.'; 
                            ?>
                        </p>
                    </div>

                    <?php if (count($educations) > 0): ?>
                    <div class="mb-5">
                        <h4>Education</h4>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Year</th>
                                        <th>Degree</th>
                                        <th>Major</th>
                                        <th>Institution</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($educations as $edu): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($edu['year_end']); ?></td>
                                        <td class="fw-bold"><?php echo htmlspecialchars($edu['degree']); ?></td>
                                        <td><?php echo htmlspecialchars($edu['major']); ?></td>
                                        <td><?php echo htmlspecialchars($edu['institution']); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <?php if (count($certifications) > 0): ?>
                    <div class="mb-5">
                        <h4>Certifications</h4>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($certifications as $cert): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 border-0 border-bottom">
                                <div>
                                    <div class="fw-bold text-primary"><?php echo htmlspecialchars($cert['certificate_name']); ?></div>
                                    <small class="text-muted"><?php echo htmlspecialchars($cert['issuer']); ?></small>
                                </div>
                                <span class="badge bg-light text-dark rounded-pill border"><?php echo htmlspecialchars($cert['year']); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <?php if (count($courses) > 0): ?>
                    <div class="mb-5">
                        <h4>Courses</h4>
                        <div class="row g-3">
                            <?php foreach ($courses as $course): ?>
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light h-100">
                                    <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($course['course_name']); ?></div>
                                    <small class="text-muted d-block">Semester: <?php echo htmlspecialchars($course['semester']); ?></small>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php if (count($publications) > 0): ?>
                    <div class="mt-5">
                        
                        <div class="pub-header">
                            <h4 style="border: none; margin: 0; padding: 0;">Publications</h4>
                            
                            <?php 
                                // Cari Link SINTA dari array $socials
                                $sinta_link = "#";
                                foreach($socials as $soc) {
                                    if (strtolower($soc['platform']) == 'sinta') {
                                        $sinta_link = $soc['url'];
                                        break;
                                    }
                                }
                            ?>
                            <a href="<?php echo htmlspecialchars($sinta_link); ?>" target="_blank" class="btn-sinta">
                                Lihat semua di SINTA
                            </a>
                        </div>

                        <div class="pub-filters">
                            <button class="filter-btn active">Most Cited</button>
                            <button class="filter-btn">Latest</button>
                            <button class="filter-btn">Oldest</button>
                        </div>

                        <div class="row g-4">
                            <?php 
                                // Cari jumlah sitasi tertinggi untuk badge "Most Cited"
                                $max_citation = 0;
                                foreach ($publications as $pub) {
                                    if ($pub['citations'] > $max_citation) {
                                        $max_citation = $pub['citations'];
                                    }
                                }
                            ?>

                            <?php foreach ($publications as $pub): ?>
                            <div class="col-md-6"> <div class="pub-card">
                                    
                                    <div>
                                        <?php if ($pub['citations'] == $max_citation && $max_citation > 0): ?>
                                            <span class="badge-most-cited">Most Cited</span>
                                        <?php else: ?>
                                            <div style="height: 28px;"></div> <?php endif; ?>

                                        <h5 class="pub-title">
                                            <?php echo htmlspecialchars($pub['title']); ?>
                                        </h5>

                                        <div class="pub-meta">
                                            <span><?php echo htmlspecialchars($pub['year']); ?></span>
                                            <span class="citation-count">
                                                <?php echo htmlspecialchars($pub['citations']); ?> citations
                                            </span>
                                        </div>
                                    </div>

                                    <a href="<?php echo htmlspecialchars($pub['url']); ?>" target="_blank" class="btn-read">
                                        Baca
                                    </a>

                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                    </div>
                    <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/footer.php'; ?>

</body>
</html>