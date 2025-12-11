<?php

/**
 * FILE: public/staff_detail.php
 * FUNGSI: Detail Profil + Grouping Courses + JS Filter + Badge Most Cited
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$id_staff = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_staff === 0) {
    header("Location: profile.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

// --- AMBIL DATA STAFF ---
$query = "SELECT * FROM staff WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id_staff);
$stmt->execute();
$staff = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$staff) {
    die("<div class='container py-5 text-center'><h3>Data Staff Tidak Ditemukan</h3><a href='profile.php' class='btn btn-primary'>Kembali</a></div>");
}

// --- AMBIL DATA PENDUKUNG ---

// A. Social Media
$query_sosmed = "SELECT sm.url, smp.name as platform, smp.icon 
                 FROM staff_social_media sm
                 JOIN social_media_platform smp ON sm.platform_id = smp.id
                 WHERE sm.staff_id = :id";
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

// E. MATA KULIAH (Diambil lalu Dikelompokkan)
$stmt_course = $db->prepare("SELECT semester, course_name FROM staff_course WHERE staff_id = :id ORDER BY semester ASC, course_name ASC");
$stmt_course->bindParam(':id', $id_staff);
$stmt_course->execute();
$raw_courses = $stmt_course->fetchAll(PDO::FETCH_ASSOC);

// Logika Grouping: Ganjil / Genap
$grouped_courses = [];
if ($raw_courses) {
    foreach ($raw_courses as $c) {
        $sem = !empty($c['semester']) ? ucfirst($c['semester']) : 'Lainnya';
        $grouped_courses[$sem][] = $c;
    }
}

// F. PUBLIKASI
$stmt_pub = $db->prepare("SELECT title, year, citations, url FROM staff_publications WHERE staff_id = :id ORDER BY citations DESC");
$stmt_pub->bindParam(':id', $id_staff);
$stmt_pub->execute();
$publications = $stmt_pub->fetchAll(PDO::FETCH_ASSOC);

// --- LOGIKA MENCARI SITASI TERTINGGI UNTUK BADGE ---
$max_citations = 0;
foreach ($publications as $pub) {
    $val = (int)($pub['citations'] ?? 0);
    if ($val > $max_citations) {
        $max_citations = $val;
    }
}

$page_title = htmlspecialchars($staff['name'] ?? '') . ' - Lab InLET';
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
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .detail-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 8rem;
            padding-bottom: 4rem;
        }

        .detail-avatar {
            width: 200px;
            height: 200px;
            min-width: 200px;
            min-height: 200px;
            aspect-ratio: 1/1;
            border-radius: 50%;
            border: 6px solid rgba(255, 255, 255, 0.3);
            object-fit: cover;
            background-color: #fff;
        }

        .expertise-badge {
            background-color: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-right: 5px;
            display: inline-block;
            margin-bottom: 5px;
        }

        .btn-social-white {
            background-color: #ffffff;
            color: var(--primary-color);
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
            background-color: #f0f0f0;
            transform: translateY(-2px);
        }

        .sidebar-card {
            background-color: var(--primary-color);
            color: white;
            border-radius: 15px;
            padding: 30px;
            height: 100%;
            box-shadow: var(--shadow);
        }

        .info-label {
            font-size: 0.9rem;
            font-weight: 600;
            opacity: 0.9;
            text-transform: uppercase;
        }

        .info-value {
            font-size: 1.1rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        /* --- STYLE BARU: BADGE MOST CITED --- */
        .badge-most-cited {
            display: inline-block;
            background-color: #FEF3C7;
            /* Kuning muda lembut */
            color: #B45309;
            /* Coklat kekuningan (Amber) */
            border: 1px solid #FCD34D;
            /* Border kuning */
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        /* Filters & Cards */
        .pub-filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .filter-btn {
            border: 1px solid #e5e7eb;
            background: white;
            color: #666;
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pub-card {
            background: #fff;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            padding: 24px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.3s ease;
        }

        .pub-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(57, 103, 248, 0.15);
        }

        .pub-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-read {
            display: block;
            width: 100%;
            text-align: center;
            padding: 10px 0;
            border: 1px solid var(--primary-color);
            border-radius: 8px;
            background: transparent;
            color: var(--primary-color) !important;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: auto;
        }

        .btn-read:hover {
            background: var(--primary-color);
            color: white !important;
        }

        .btn-sinta {
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
            padding: 8px 20px;
            border-radius: 50px;
            text-decoration: none;
            transition: 0.3s;
            font-weight: 500;
        }

        .btn-sinta:hover {
            background: var(--primary-color);
            color: white;
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="detail-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 text-center mb-4 mb-md-0">
                    <div class="staff-img-wrapper d-inline-block">
                        <?php
                        // Logika gambar yang benar menggunakan variabel $staff
                        $img_src = !empty($staff['profile_image'])
                            ? BASE_URL . 'uploads/staff/' . htmlspecialchars($staff['profile_image'])
                            : 'https://ui-avatars.com/api/?name=' . urlencode($staff['name']) . '&background=random&size=200&color=fff';
                        ?>

                        <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($staff['name']); ?>" class="detail-avatar">
                    </div>
                </div>

                <div class="col-md-8 text-center text-md-start">
                    <h1 class="fw-bold mb-2"><?php echo htmlspecialchars($staff['name'] ?? ''); ?></h1>

                    <div class="mb-4">
                        <?php if (count($expertises) > 0): ?>
                            <?php foreach ($expertises as $exp): ?>
                                <span class="expertise-badge"><?php echo htmlspecialchars($exp ?? ''); ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <div>
                        <?php foreach ($socials as $sosmed): ?>
                            <a href="<?php echo htmlspecialchars($sosmed['url'] ?? '#'); ?>" target="_blank" class="btn-social-white">
                                <?php if (!empty($sosmed['icon'])): ?>
                                    <i class="<?php echo htmlspecialchars($sosmed['icon']); ?> me-1"></i>
                                <?php endif; ?>
                                <?php echo ucfirst(htmlspecialchars($sosmed['platform'] ?? '')); ?>
                            </a>
                        <?php endforeach; ?>

                        <?php
                        $has_email_in_social = false;
                        foreach ($socials as $s) {
                            if (strtolower($s['platform']) == 'email') $has_email_in_social = true;
                        }

                        if (!empty($staff['email']) && !$has_email_in_social):
                        ?>
                            <a href="mailto:<?php echo htmlspecialchars($staff['email']); ?>" class="btn-social-white">
                                <i class="fa-solid fa-envelope me-1"></i> Email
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
                    <div class="sidebar-card">
                        <div class="mb-4">
                            <div class="info-label">NIP</div>
                            <div class="info-value"><?php echo !empty($staff['nip']) ? htmlspecialchars($staff['nip']) : '-'; ?></div>
                        </div>
                        <div class="mb-4">
                            <div class="info-label">NIDN</div>
                            <div class="info-value"><?php echo !empty($staff['nidn']) ? htmlspecialchars($staff['nidn']) : '-'; ?></div>
                        </div>
                        <div class="mb-4">
                            <div class="info-label">Jabatan</div>
                            <div class="info-value"><?php echo htmlspecialchars($staff['position'] ?? '-'); ?></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">

                    <div class="mb-5">
                        <h4 class="text-primary fw-bold mb-3 border-bottom pb-2">Biography</h4>
                        <p class="text-secondary lh-lg">
                            <?php echo !empty($staff['bio']) ? nl2br(htmlspecialchars($staff['bio'])) : 'Belum ada informasi biografi.'; ?>
                        </p>
                    </div>

                    <?php if (count($educations) > 0): ?>
                        <div class="mb-5">
                            <h4 class="text-primary fw-bold mb-3 border-bottom pb-2">Education</h4>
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
                                                <td><?php echo htmlspecialchars($edu['year_end'] ?? '-'); ?></td>
                                                <td class="fw-bold"><?php echo htmlspecialchars($edu['degree'] ?? '-'); ?></td>
                                                <td><?php echo htmlspecialchars($edu['major'] ?? '-'); ?></td>
                                                <td><?php echo htmlspecialchars($edu['institution'] ?? '-'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (count($certifications) > 0): ?>
                        <div class="mb-5">
                            <h4 class="text-primary fw-bold mb-3 border-bottom pb-2">Certifications</h4>
                            <div class="list-group list-group-flush">
                                <?php foreach ($certifications as $cert): ?>
                                    <div class="list-group-item px-0 border-bottom d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($cert['certificate_name'] ?? ''); ?></div>
                                            <small class="text-muted"><i class="bi bi-building me-1"></i> <?php echo htmlspecialchars($cert['issuer'] ?? ''); ?></small>
                                        </div>
                                        <?php if (($cert['year'] ?? 0) > 0): ?>
                                            <span class="badge bg-light text-dark border"><?php echo htmlspecialchars($cert['year']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (count($grouped_courses) > 0): ?>
                        <div class="mb-5">
                            <h4 class="text-primary fw-bold mb-3 border-bottom pb-2">Courses</h4>

                            <?php foreach ($grouped_courses as $semester => $courses_in_sem): ?>
                                <div class="mb-3">
                                    <h6 class="fw-bold text-dark badge bg-warning text-dark fs-6">
                                        <i class="bi bi-bookmark-fill me-1"></i> Semester <?php echo htmlspecialchars($semester); ?>
                                    </h6>
                                </div>
                                <div class="row g-3 mb-4">
                                    <?php foreach ($courses_in_sem as $course): ?>
                                        <div class="col-md-6">
                                            <div class="p-3 border rounded bg-light h-100 position-relative" style="border-left: 5px solid var(--primary-color) !important;">
                                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($course['course_name'] ?? ''); ?></div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endforeach; ?>

                        </div>
                    <?php endif; ?>

                    <?php if (count($publications) > 0): ?>
                        <div class="mt-5">
                            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                                <h4 class="text-primary fw-bold m-0">Publications</h4>
                                <?php
                                $sinta_link = "#";
                                foreach ($socials as $soc) {
                                    if (stripos($soc['platform'] ?? '', 'sinta') !== false) {
                                        $sinta_link = $soc['url'];
                                        break;
                                    }
                                }
                                ?>
                                <?php if ($sinta_link !== "#"): ?>
                                    <a href="<?php echo htmlspecialchars($sinta_link); ?>" target="_blank" class="btn-sinta">Lihat semua di SINTA</a>
                                <?php endif; ?>
                            </div>

                            <div class="pub-filters">
                                <button class="filter-btn active" onclick="sortPublications('most-cited', this)">Most Cited</button>
                                <button class="filter-btn" onclick="sortPublications('latest', this)">Latest</button>
                                <button class="filter-btn" onclick="sortPublications('oldest', this)">Oldest</button>
                            </div>

                            <div class="row g-4" id="publications-container">
                                <?php foreach ($publications as $pub):
                                    $year = (int)($pub['year'] ?? 0);
                                    $citations = (int)($pub['citations'] ?? 0);
                                ?>
                                    <div class="col-md-6 d-flex align-items-stretch pub-item"
                                        data-year="<?php echo $year; ?>"
                                        data-citations="<?php echo $citations; ?>">

                                        <div class="pub-card w-100">
                                            <div>
                                                <?php if ($citations > 0 && $citations == $max_citations): ?>
                                                    <span class="badge-most-cited">Most Cited</span>
                                                <?php else: ?>
                                                    <div style="height: 29px; margin-bottom: 15px;"></div>
                                                <?php endif; ?>

                                                <h5 class="pub-title" title="<?php echo htmlspecialchars($pub['title'] ?? ''); ?>">
                                                    <?php echo htmlspecialchars($pub['title'] ?? ''); ?>
                                                </h5>
                                                <div class="text-muted small mb-3">
                                                    <span class="me-3"><i class="bi bi-calendar"></i> <?php echo htmlspecialchars($year ?: '-'); ?></span>
                                                    <span class="bg-light px-2 py-1 rounded border"><i class="bi bi-quote"></i> <?php echo htmlspecialchars($citations); ?> citations</span>
                                                </div>
                                            </div>

                                            <a href="<?php echo htmlspecialchars($pub['url'] ?? '#'); ?>" target="_blank" class="btn-read">
                                                Baca Artikel
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/js/main.js">
        function sortPublications(sortType, btn) {
            const buttons = document.querySelectorAll('.filter-btn');
            buttons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const container = document.getElementById('publications-container');
            const items = Array.from(container.getElementsByClassName('pub-item'));

            items.sort((a, b) => {
                const yearA = parseInt(a.getAttribute('data-year'));
                const yearB = parseInt(b.getAttribute('data-year'));
                const citA = parseInt(a.getAttribute('data-citations'));
                const citB = parseInt(b.getAttribute('data-citations'));

                if (sortType === 'most-cited') {
                    return citB - citA; // Descending citations
                } else if (sortType === 'latest') {
                    return yearB - yearA; // Descending year
                } else if (sortType === 'oldest') {
                    return yearA - yearB; // Ascending year
                }
            });

            container.innerHTML = '';
            items.forEach(item => container.appendChild(item));
        }
    </script>
</body>

</html>