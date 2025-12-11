<?php

/**
 * FILE: public/service_main.php (Halaman Utama Service + Cek Status)
 * UPDATE: Button Orange Kanan & Tracking Wide
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

// Translated: Service - Lab InLET
$page_title = 'Service - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// 1. AMBIL DATA SEMUA RUANGAN
$query_rooms = "SELECT * FROM lab_rooms ORDER BY id_room ASC";
$stmt = $db->prepare($query_rooms);
$stmt->execute();
$rooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. LOGIKA TRACKING BOOKING
$track_result = null;
$track_error = null;

if (isset($_GET['track_code'])) {
    $code = trim($_GET['track_code']);

    $q_track = "SELECT b.*, r.room_name FROM booking b 
                LEFT JOIN lab_rooms r ON b.room_id = r.id_room 
                WHERE booking_code = :code LIMIT 1";
    $stmt_track = $db->prepare($q_track);
    $stmt_track->execute([':code' => $code]);
    $track_result = $stmt_track->fetch(PDO::FETCH_ASSOC);

    // Translated: Kode Booking <b>...</b> tidak ditemukan.
    if (!$track_result) {
        $track_error = "Booking Code <b>" . htmlspecialchars($code) . "</b> not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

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
            --btn-orange: #fd7e14;
            /* Warna Oren Baru */
            --btn-orange-hover: #e36d0d;
        }

        /* --- HERO SECTION --- */
        .service-hero {
            background: var(--primary-color) !important;
            color: var(--text-light);
            position: relative;
            min-height: 70vh;

            padding-top: clamp(110px, 10vw, 160px);
            padding-bottom: clamp(40px, 6vw, 90px);

            display: flex;
            align-items: center;
            overflow: hidden;
            background: none;
        }

        .hero-badge {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 8px 24px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
            color: white;
        }

        /* --- ROOM CARD STYLE --- */
        .room-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(57, 103, 248, 0.15);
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
            transform: scale(1.05);
        }

        .card-body {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card-title {
            font-weight: 700;
            font-size: 1.25rem;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .card-text {
            color: #666;
            font-size: 0.95rem;
            flex-grow: 1;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        /* --- UPDATE TOMBOL (OREN & KANAN) --- */
        .btn-show-more {
            background-color: var(--btn-orange);
            /* Ganti jadi OREN */
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            border: none;

            align-self: flex-end;
            /* PINDAH KE KANAN */

            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-show-more:hover {
            background-color: var(--btn-orange-hover);
            /* Oren Gelap */
            color: white;
            transform: translateX(5px);
        }

        .section-title-wrapper {
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
            padding-left: 1.5rem;
        }

        .section-title {
            font-weight: 800;
            color: #333;
            margin-bottom: 0.2rem;
        }

        /* --- STYLE KHUSUS TRACKING (LEBAR PENUH) --- */
        .tracking-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }

        .tracking-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            border: 1px solid #e9ecef;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);

            width: 100%;
            /* DIBUAT LEBAR PENUH */
            max-width: 100%;
            /* HAPUS PEMBATASAN LEBAR */
        }

        .timeline {
            position: relative;
            padding-left: 30px;
            border-left: 2px solid #e0e0e0;
            margin-left: 10px;
            margin-top: 20px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -37px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            border: 3px solid #e0e0e0;
            z-index: 1;
        }

        .timeline-item.active::before {
            border-color: #198754;
        }

        .timeline-item.active .time-title {
            color: #198754;
        }

        .timeline-item.rejected::before {
            border-color: #dc3545;
        }

        .timeline-item.rejected .time-title {
            color: #dc3545;
        }

        .time-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 5px;
            line-height: 1.2;
        }

        .time-desc {
            display: block;
            font-size: 0.85rem;
            color: #6c757d;
            line-height: 1.4;
        }

        .status-badge {
            display: inline-block;
            background-color: #1e40af;
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .timeline-item:not(.active):not(.rejected) .status-badge {
            background-color: #94a3b8;
        }

        .timeline-item.rejected .status-badge {
            background-color: #dc3545;
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="page-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="btn btn-small1 text-light rounded-pill mb-3">Fasilitas & Layanan</span>
            <h1 class="display-4 fw-bold mb-3">Our Services</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <p class="lead opacity-75">
                        Daftar fasilitas laboratorium yang siap mendukung kegiatan akademik dan penelitian Anda.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white">
        <div class="container">

            <div class="row mb-4">
                <div class="col-12">
                    <div class="section-title-wrapper">
                        <h2 class="section-title">Laboratory Rooms</h2>
                        <p class="text-muted m-0">Rooms available for practicum and research</p>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <?php if (count($rooms) > 0): ?>
                    <?php foreach ($rooms as $row): ?>
                        <div class="col-md-6 col-lg-6 d-flex align-items-stretch">
                            <div class="room-card w-100">
                                <div class="card-img-wrapper">
                                    <?php
                                    $gambar = !empty($row['image_room']) ? BASE_URL . 'uploads/rooms/' . $row['image_room'] : 'https://placehold.co/600x400?text=No+Image';
                                    ?>
                                    <img src="<?php echo $gambar; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['room_name']); ?>">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($row['room_name']); ?></h5>
                                    <div class="card-text">
                                        <div class="mb-2">
                                            <i class="bi bi-geo-alt-fill text-primary me-2"></i>
                                            <?php echo htmlspecialchars($row['location']); ?>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="bi bi-people-fill me-2"></i> Capacity: <?php echo $row['capacity']; ?> People
                                        </div>
                                    </div>

                                    <a href="service.php?room_id=<?php echo $row['id_room']; ?>" class="btn-show-more">
                                        Room Details <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-building-slash display-1 text-muted mb-3 d-block"></i>
                        <h5 class="text-muted">No room data available yet.</h5>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="tracking-section" id="cek-status">
        <div class="container">
            <div class="tracking-box">
                <div class="text-center mb-4">
                    <h5 class="fw-bold mb-2 text-primary"><i class="bi bi-search"></i> Check Booking Status</h5>
                    <p class="text-muted small">Enter your Booking Code to view the approval status.</p>
                </div>

                <form action="#cek-status" method="GET" class="input-group mb-4">
                    <input type="text" name="track_code" class="form-control form-control-lg" placeholder="Example: BK-2025..." value="<?php echo isset($_GET['track_code']) ? htmlspecialchars($_GET['track_code']) : ''; ?>" required>
                    <button type="submit" class="btn btn-primary px-4">Track</button>
                </form>

                <?php if ($track_error): ?>
                    <div class="alert alert-danger d-flex align-items-center justify-content-center">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div><?php echo $track_error; ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($track_result): ?>
                    <div class="card border-0 shadow-sm p-4 bg-white mt-3" style="background: #f8f9fa !important;">
                        <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
                            <h6 class="fw-bold text-dark m-0">Borrower Details</h6>
                            <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($track_result['booking_code']); ?></span>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-4 mb-2"><small class="text-muted d-block">Name</small><span class="fw-bold"><?php echo htmlspecialchars($track_result['name']); ?></span></div>
                            <div class="col-md-4 mb-2"><small class="text-muted d-block">Activity</small><span class="fw-bold"><?php echo htmlspecialchars($track_result['activity_name']); ?></span></div>
                            <div class="col-md-4 mb-2"><small class="text-muted d-block">Date</small><span class="fw-bold text-primary"><?php echo date('d M Y', strtotime($track_result['date_start'])); ?></span></div>
                        </div>

                        <h6 class="fw-bold text-dark border-bottom pb-2 mb-4">Status History</h6>

                        <div class="timeline">
                            <?php
                            $s = $track_result['status'];
                            // Logic Status
                            $isPending   = ($s == 'Pending');
                            $inReview    = ($s == 'In Review');
                            $isApproved  = ($s == 'Approved');
                            $isRejected  = ($s == 'Rejected');
                            $isDone      = ($s == 'Completed');

                            $step2_active = (!$isPending);
                            $step3_active = ($isApproved || $isRejected || $isDone);
                            $step4_active = ($isDone);

                            // Translated: Menunggu -> Waiting, Sedang Proses -> In Process, Selesai -> Complete
                            $badge2 = "Waiting";
                            if ($inReview) $badge2 = "In Process";
                            if ($isApproved || $isRejected || $isDone) $badge2 = "Complete";

                            // Translated: Disetujui -> Approved, Ditolak -> Rejected
                            $badge3 = "-";
                            if ($isApproved || $isDone) $badge3 = "Approved";
                            if ($isRejected) $badge3 = "Rejected";

                            // Translated: Terlaksana -> Executed
                            $badge4 = "-";
                            if ($isDone) $badge4 = "Executed";
                            ?>

                            <div class="timeline-item active">
                                <div class="time-title">Request Sent</div>
                                <span class="time-desc">Booking data has successfully entered our system.</span>
                                <div class="status-badge">Sent</div>
                            </div>

                            <div class="timeline-item <?php echo $step2_active ? 'active' : ''; ?>">
                                <div class="time-title">Admin Verification</div>
                                <span class="time-desc">
                                    <?php if ($isPending) echo "Waiting for verification queue.";
                                    // Translated: Berkas sedang diperiksa oleh Admin. -> Files are being checked by Admin.
                                    else echo "Files are being checked by Admin."; ?>
                                </span>
                                <div class="status-badge"><?php echo $badge2; ?></div>
                            </div>

                            <div class="timeline-item <?php if ($isRejected) echo 'rejected';
                                                        elseif ($step3_active) echo 'active'; ?>">
                                <div class="time-title">
                                    <?php if ($isRejected) echo "Rejected";
                                    elseif ($step3_active) echo "Approved";
                                    else echo "Admin Decision"; ?>
                                </div>
                                <span class="time-desc">
                                    <?php if ($isRejected) echo "We apologize, your submission was rejected.";
                                    // Translated: Jadwal telah dikonfirmasi dan disetujui. -> Schedule has been confirmed and approved.
                                    elseif ($step3_active) echo "Schedule has been confirmed and approved.";
                                    // Translated: Menunggu persetujuan akhir. -> Waiting for final approval.
                                    else echo "Waiting for final approval."; ?>
                                </span>
                                <div class="status-badge"><?php echo $badge3; ?></div>
                            </div>

                            <div class="timeline-item <?php echo $step4_active ? 'active' : ''; ?>">
                                <div class="time-title">Completed</div>
                                <span class="time-desc">Activity has been executed successfully.</span>
                                <div class="status-badge"><?php echo $badge4; ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include __DIR__ . '/../includes/contactUs.php'; ?>
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>
</body>

</html>