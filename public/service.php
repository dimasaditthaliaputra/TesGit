<?php

/**
 * FILE: public/service.php
 * FUNGSI: Service (Layout: Atas Info, Bawah Kalender & Booking)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$page_title = 'Service - Lab InLET';
$database = new Database();
$db = $database->getConnection();

// 1. DATA RUANGAN
$query_room = "SELECT * FROM lab_rooms LIMIT 1";
$stmt_room = $db->query($query_room);
$room = $stmt_room->fetch(PDO::FETCH_ASSOC);

// 2. PROFILE & TERMS
$query_profile = "SELECT operating_hours FROM institution_profile LIMIT 1";
$stmt_profile = $db->query($query_profile);
$profile = $stmt_profile->fetch(PDO::FETCH_ASSOC);

// 3. FASILITAS
$query_facilities = "SELECT facility_name, quantity FROM lab_facilities LIMIT 10";
$stmt_facilities = $db->query($query_facilities);
$facilities = $stmt_facilities->fetchAll(PDO::FETCH_ASSOC);
$half = ceil(count($facilities) / 2);
$col1 = array_slice($facilities, 0, $half);
$col2 = array_slice($facilities, $half);

// 4. JADWAL APPROVED
$query_all_schedule = "SELECT institution, name, activity_name, status,
                       (date_start || ' ' || time_start) as start_time, 
                       (date_end || ' ' || time_end) as end_time 
                       FROM booking 
                       WHERE status IN ('Disetujui', 'Approved') 
                       ORDER BY date_start ASC, time_start ASC";
$stmt_all = $db->prepare($query_all_schedule);
$stmt_all->execute();
$all_bookings = $stmt_all->fetchAll(PDO::FETCH_ASSOC);
$json_bookings = json_encode($all_bookings);


// 5. TRACKING BOOKING (JIKA ADA)
// --- [LOGIKA PENCARIAN STATUS] ---
$track_result = null;
$track_error = null;

if (isset($_GET['track_code'])) {
    $code = trim($_GET['track_code']);

    // Cari data booking berdasarkan kode
    $q_track = "SELECT b.*, r.room_name FROM booking b 
                LEFT JOIN lab_rooms r ON b.room_id = r.id_room 
                WHERE booking_code = :code LIMIT 1";
    $stmt_track = $db->prepare($q_track);
    $stmt_track->execute([':code' => $code]);
    $track_result = $stmt_track->fetch(PDO::FETCH_ASSOC);

    if (!$track_result) {
        $track_error = "Kode Booking <b>" . htmlspecialchars($code) . "</b> tidak ditemukan.";
    }
}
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
        /* GLOBAL HEADER */
        .service-hero {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: var(--text-light);
            padding-top: 8rem;
            padding-bottom: 5rem;
            position: relative;
            overflow: hidden;
        }

        .badge-hero {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 6px 20px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 1rem;
            color: var(--text-light);
        }

        /* CARD UTAMA */
        .service-container {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #f0f0f0;
            margin-top: 20px;
            position: relative;
            z-index: 10;
            padding-bottom: 40px;
            /* Ruang bawah */
        }

        /* --- BAGIAN ATAS: FOTO & INFO --- */
        .top-section {
            display: flex;
            flex-wrap: wrap;
        }

        /* Kiri: Foto */
        .room-image-col {
            width: 50%;
            background: #f8f9fa;
            min-height: 400px;
            position: relative;
        }

        .room-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            inset: 0;
        }

        /* Kanan: Info */
        .room-details-col {
            width: 50%;
            padding: 40px;
        }

        .badge-room {
            background: var(--primary-color);
            color: white;
            padding: 6px 18px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 15px;
        }

        .facility-list li {
            margin-bottom: 8px;
            font-size: 0.9rem;
            color: var(--text-secondary);
            display: flex;
            align-items: center;
        }

        .facility-list li i {
            color: var(--primary-color);
            font-weight: bold;
            margin-right: 10px;
        }

        .qty-badge {
            font-weight: 700;
            color: var(--primary-dark);
            margin-right: 5px;
        }

        .operating-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            border-left: 4px solid var(--primary-color);
        }

        /* --- BAGIAN TENGAH: KALENDER (CARD SENDIRI) --- */
        .calendar-container {
            padding: 0 40px;
            margin-top: 30px;
        }

        .calendar-card {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            border: 1px solid #eef2ff;
        }

        .cal-header-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cal-layout {
            display: flex;
            gap: 30px;
        }

        /* Kalender 60% */
        .cal-left-col {
            flex: 6;
        }

        /* Detail 40% */
        .cal-right-col {
            flex: 4;
            border-left: 1px solid #eee;
            padding-left: 20px;
        }

        /* Style Tanggal */
        .cal-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .cal-nav button {
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.2rem;
            cursor: pointer;
        }

        .cal-days {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            text-align: center;
            font-weight: 600;
            color: #aaa;
            margin-bottom: 10px;
            font-size: 0.85rem;
        }

        .cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
        }

        .cal-date {
            height: 40px;
            width: 40px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.9rem;
            color: #555;
            cursor: pointer;
            transition: all 0.2s;
        }

        .cal-date:hover:not(.empty):not(.past) {
            background: #f0f0f0;
        }

        .cal-date.booked {
            background: var(--primary-color);
            color: white;
            font-weight: bold;
            box-shadow: 0 3px 8px rgba(57, 103, 248, 0.3);
        }

        .cal-date.past {
            color: #ddd;
            cursor: default;
        }

        .cal-date.today {
            border: 2px solid var(--accent-color);
            font-weight: bold;
        }

        .cal-date.selected {
            background: var(--primary-dark);
            color: white;
            transform: scale(1.1);
        }

        /* Detail Jadwal Kanan */
        .sch-list {
            max-height: 250px;
            overflow-y: auto;
            margin-top: 10px;
        }

        .sch-item {
            background: #f9fafb;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 10px;
            border-left: 3px solid var(--primary-color);
        }

        .sch-time {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 0.85rem;
        }

        .sch-org {
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
        }

        .no-sch {
            color: #aaa;
            text-align: center;
            margin-top: 30px;
            font-size: 0.9rem;
        }

        /* --- BAGIAN BAWAH: BOOKING --- */
        .booking-section {
            padding: 30px 40px 0 40px;
            text-align: center;
        }

        .btn-book {
            background: var(--primary-color);
            color: white;
            padding: 12px 40px;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
            display: inline-block;
            width: 100%;
            max-width: 400px;
        }

        .btn-book:hover:not(:disabled) {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(57, 103, 248, 0.3);
        }

        .btn-book:disabled {
            background: #e5e7eb;
            color: #9ca3af;
            cursor: not-allowed;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {

            .room-image-col,
            .room-details-col {
                width: 100%;
            }

            .room-image-col {
                min-height: 300px;
            }

            .cal-layout {
                flex-direction: column;
            }

            .cal-right-col {
                border-left: none;
                border-top: 1px solid #eee;
                padding-left: 0;
                padding-top: 20px;
            }
        }

        /* Form Animation */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* --- STYLE SLOT JAM (DETAIL JADWAL) --- */
        .time-slot {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            border: 1px solid transparent;
        }

        /* Slot Kosong (Available) */
        .slot-free {
            background-color: #f0fdf4;
            /* Hijau Muda */
            border-color: #bbf7d0;
            color: #166534;
        }

        /* Slot Terisi (Booked) */
        .slot-booked {
            background-color: #fef2f2;
            /* Merah Muda */
            border-color: #fecaca;
            color: #991b1b;
            opacity: 0.8;
            /* Agak pudar sesuai request */
        }

        .slot-time {
            font-weight: 700;
        }

        .slot-status {
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        /* --- TAMBAHAN: NESTED CALENDAR CARD (Kiri) --- */
        .calendar-card {
            background: #ffffff;
            border-radius: 15px;
            margin: 20px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
        }

        .cal-layout {
            display: flex;
            gap: 15px;
        }

        /* Kalender */
        .cal-left-col {
            flex: 1;
        }

        /* List */
        .cal-right-col {
            width: 40%;
            border-left: 1px solid #eee;
            padding-left: 10px;
            display: flex;
            flex-direction: column;
        }

        /* --- TAMBAHAN: STEPPER (Kanan) --- */
        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }

        .stepper-wrapper::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #e0e0e0;
            z-index: 1;
        }

        .step-item {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 33.33%;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 5px auto;
            font-weight: bold;
            color: #999;
            transition: all 0.3s;
        }

        .step-text {
            font-size: 0.75rem;
            color: #999;
            font-weight: 600;
        }

        /* Step Aktif & Selesai */
        .step-item.active .step-circle {
            border-color: var(--primary-color);
            background: var(--primary-color);
            color: #fff;
        }

        .step-item.active .step-text {
            color: var(--primary-color);
        }

        .step-item.completed .step-circle {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #fff;
        }

        /* Tombol Navigasi Form */
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .btn-prev {
            background: #f1f1f1;
            color: #555;
            padding: 8px 20px;
            border-radius: 50px;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-prev:hover {
            background: #e0e0e0;
        }

        /* Kotak Summary */
        .summary-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .sum-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            border-bottom: 1px solid #eee;
            padding-bottom: 8px;
            font-size: 0.9rem;
        }

        .sum-row:last-child {
            border: none;
            margin: 0;
            padding: 0;
        }

        .sum-val {
            font-weight: 700;
            color: #333;
            text-align: right;
        }

        /* Style Tracking Box */
        /* --- STYLE TRACKING (GESYA STYLE CENTER) --- */
        .tracking-section {
            padding: 0 40px;
            margin-top: 30px;
            margin-bottom: 40px;
            display: flex;
            justify-content: center;
            /* KUNCI 1: Bikin posisi ke tengah */
        }

        .tracking-box {
            background: #ffffff;
            /* KUNCI 2: Background Putih */
            padding: 40px;
            border-radius: 15px;
            border: 1px solid #e9ecef;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            /* Tambah bayangan halus */
            width: 100%;
            max-width: 700px;
            /* KUNCI 3: Batasi lebarnya biar gak full layar */
        }

        /* Timeline Status */
        /* --- TIMELINE STYLE (DESKRIPSI DI BAWAH) --- */
        .timeline {
            position: relative;
            padding-left: 30px;
            /* Ruang untuk garis */
            border-left: 2px solid #e0e0e0;
            /* Garis vertikal abu-abu */
            margin-left: 10px;
            margin-top: 20px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            /* Jarak antar status */
        }

        /* Titik Bulat (Marker) */
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -37px;
            /* Geser biar pas di tengah garis */
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            /* Tengah putih */
            border: 3px solid #e0e0e0;
            /* Pinggir abu */
            z-index: 1;
        }

        /* Kalo Status Aktif (Hijau) */
        .timeline-item.active::before {
            background: #fff;
            border-color: #198754;
            /* Hijau */
        }

        .timeline-item.active .time-title {
            color: #198754;
            /* Judul jadi hijau */
        }

        /* Kalo Status Ditolak (Merah) */
        .timeline-item.rejected::before {
            background: #fff;
            border-color: #dc3545;
        }

        .timeline-item.rejected .time-title {
            color: #dc3545;
        }

        /* Teks Judul & Deskripsi */
        .time-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 5px;
            /* Jarak antara Judul dan Deskripsi */
            line-height: 1.2;
        }

        .time-desc {
            display: block;
            /* Pastikan dia turun ke bawah (Block element) */
            font-size: 0.85rem;
            color: #6c757d;
            /* Warna abu text */
            line-height: 1.4;
        }

        /* --- STYLE BADGE STATUS (KOTAK BIRU DI BAWAH) --- */
        .status-badge {
            display: inline-block;
            background-color: #1e40af;
            /* Biru Tua (Sesuai Gambar) */
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-top: 8px;
            /* Jarak dari deskripsi */
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Opsional: Kalau langkah belum aktif, warnanya abu-abu saja biar rapi */
        .timeline-item:not(.active):not(.rejected) .status-badge {
            background-color: #94a3b8;
            /* Abu-abu */
        }

        /* Kalau Ditolak, warnanya Merah */
        .timeline-item.rejected .status-badge {
            background-color: #dc3545;
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../includes/navbar.php'; ?>

    <section class="service-hero text-center">
        <div class="container position-relative" style="z-index: 2;">
            <span class="badge-hero">Booking & Reservation</span>
            <h1 class="display-5 fw-bold mb-3">Laboratory Room Access</h1>
        </div>
    </section>

    <section class="pb-5 bg-white">
        <div class="container">
            <div class="service-container">

                <div class="top-section">
                    <div class="room-image-col">
                        <?php $img_src = !empty($room['image_room']) ? BASE_URL . 'assets/images/rooms/' . $room['image_room'] : 'https://placehold.co/800x600?text=Lab+Room'; ?>
                        <img src="<?php echo $img_src; ?>" alt="Lab Room" class="room-image">
                    </div>

                    <div class="room-details-col">
                        <span class="badge-room"><?php echo htmlspecialchars($room['room_name']); ?></span>
                        <h5 class="fw-bold mb-3">Capacity: <span class="text-secondary fw-normal"><?php echo $room['capacity']; ?> Students</span></h5>

                        <h6 class="fw-bold mb-3 text-dark">Facilities:</h6>

                        <div class="row mb-3">
                            <div class="col-6">
                                <ul class="facility-list"><?php if (count($col1) > 0) foreach ($col1 as $fac) echo "<li><i class='bi bi-check-lg'></i> <span class='qty-badge'>" . $fac['quantity'] . "</span> " . htmlspecialchars($fac['facility_name']) . "</li>"; ?></ul>
                            </div>
                            <div class="col-6">
                                <ul class="facility-list"><?php if (count($col2) > 0) foreach ($col2 as $fac) echo "<li><i class='bi bi-check-lg'></i> <span class='qty-badge'>" . $fac['quantity'] . "</span> " . htmlspecialchars($fac['facility_name']) . "</li>"; ?></ul>
                            </div>
                        </div>

                        <div class="operating-box">
                            <h6 class="fw-bold text-dark mb-1">Jam Operasional</h6>
                            <p class="text-secondary small m-0"><?php echo htmlspecialchars($profile['operating_hours']); ?></p>
                        </div>
                    </div>
                </div>

                <div class="calendar-container" id="calendarSection">
                    <div class="calendar-card">
                        <div class="cal-header-title">
                            <i class="bi bi-calendar-week text-primary fs-5"></i>
                            <span style="font-size: 1.1rem;">Jadwal Ketersediaan</span>
                        </div>

                        <div class="cal-layout">
                            <div class="cal-left-col">
                                <div class="cal-nav">
                                    <button onclick="changeMonth(-1)"><i class="bi bi-chevron-left"></i></button>
                                    <div class="fw-bold text-dark" id="monthLabel"></div>
                                    <button onclick="changeMonth(1)"><i class="bi bi-chevron-right"></i></button>
                                </div>
                                <div class="cal-days">
                                    <div>Mn</div>
                                    <div>Sn</div>
                                    <div>Sl</div>
                                    <div>Rb</div>
                                    <div>Km</div>
                                    <div>Jm</div>
                                    <div>Sb</div>
                                </div>
                                <div class="cal-grid" id="calendarGrid"></div>
                            </div>

                            <div class="cal-right-col">
                                <div class="text-uppercase text-muted small fw-bold mb-2" id="detailDateLabel">INFO TGL ...</div>
                                <div class="sch-list" id="scheduleList">
                                    <div class="no-sch">Pilih tanggal berwarna biru.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="booking-section">
                    <a href="service_stapper.php?room_id=<?php echo $room['id_room']; ?>" class="btn btn-book">
                        <i class="bi bi-calendar-plus me-2"></i> Book This Room
                    </a>
                </div>
    </section>

    <div class="tracking-section">
        <div class="tracking-box">
            <div class="text-center mb-4">
                <h5 class="fw-bold mb-2 text-primary"><i class="bi bi-search"></i> Cek Status Booking</h5>
                <p class="text-muted small">Masukkan Kode Booking Anda untuk melihat status persetujuan.</p>
            </div>

            <form action="" method="GET" class="input-group mb-4">
                <input type="text" name="track_code" class="form-control form-control-lg" placeholder="Contoh: BK-2025..." value="<?php echo isset($_GET['track_code']) ? htmlspecialchars($_GET['track_code']) : ''; ?>" required>
                <button type="submit" class="btn btn-primary px-4 fw-bold">Lacak</button>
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
                        <h6 class="fw-bold text-dark m-0">Detail Peminjam</h6>
                        <span class="badge bg-primary fs-6"><?php echo htmlspecialchars($track_result['booking_code']); ?></span>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Nama</small><span class="fw-bold"><?php echo htmlspecialchars($track_result['name']); ?></span></div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Kegiatan</small><span class="fw-bold"><?php echo htmlspecialchars($track_result['activity_name']); ?></span></div>
                        <div class="col-md-4 mb-2"><small class="text-muted d-block">Tanggal</small><span class="fw-bold text-primary"><?php echo date('d M Y', strtotime($track_result['date_start'])); ?></span></div>
                    </div>
                    <h6 class="fw-bold text-dark border-bottom pb-2 mb-4">Riwayat Status</h6>

                    <div class="timeline">

                        <?php
                        $s = $track_result['status'];

                        // --- LOGIKA STATUS ---
                        $isPending   = ($s == 'Pending');
                        $inReview    = ($s == 'In Review');
                        $isApproved  = ($s == 'Approved');
                        $isRejected  = ($s == 'Rejected');
                        $isDone      = ($s == 'Completed');

                        // Logic Aktif (Warna Hijau di Garis/Titik)
                        $step2_active = (!$isPending); // Aktif kalau BUKAN Pending (berarti udah Review/Approve/Reject/Done)
                        $step3_active = ($isApproved || $isRejected || $isDone);
                        $step4_active = ($isDone);

                        // --- TEKS UNTUK KOTAK BIRU (STATUS BADGE) ---

                        // Badge Step 2 (Verifikasi)
                        $badge2 = "Menunggu"; // Default
                        if ($inReview) $badge2 = "Sedang Proses";
                        if ($isApproved || $isRejected || $isDone) $badge2 = "Selesai";

                        // Badge Step 3 (Keputusan)
                        $badge3 = "-";
                        if ($isApproved || $isDone) $badge3 = "Disetujui";
                        if ($isRejected) $badge3 = "Ditolak";

                        // Badge Step 4 (Selesai)
                        $badge4 = "-";
                        if ($isDone) $badge4 = "Terlaksana";
                        ?>

                        <div class="timeline-item active">
                            <div class="time-title">Permintaan Terkirim</div>
                            <span class="time-desc">Data booking telah berhasil masuk ke sistem kami.</span>
                            <div class="status-badge">Terkirim</div>
                        </div>

                        <div class="timeline-item <?php echo $step2_active ? 'active' : ''; ?>">
                            <div class="time-title">Verifikasi Admin</div>
                            <span class="time-desc">
                                <?php
                                if ($isPending) echo "Menunggu antrian verifikasi.";
                                else echo "Berkas sedang diperiksa oleh Admin.";
                                ?>
                            </span>
                            <div class="status-badge"><?php echo $badge2; ?></div>
                        </div>

                        <div class="timeline-item <?php if ($isRejected) echo 'rejected';
                                                    elseif ($step3_active) echo 'active'; ?>">
                            <div class="time-title">
                                <?php
                                if ($isRejected) echo "Ditolak";
                                elseif ($step3_active) echo "Disetujui";
                                else echo "Keputusan Admin";
                                ?>
                            </div>
                            <span class="time-desc">
                                <?php
                                if ($isRejected) echo "Mohon maaf, pengajuan Anda ditolak.";
                                elseif ($step3_active) echo "Jadwal telah dikonfirmasi dan disetujui.";
                                else echo "Menunggu persetujuan akhir.";
                                ?>
                            </span>
                            <div class="status-badge"><?php echo $badge3; ?></div>
                        </div>

                        <div class="timeline-item <?php echo $step4_active ? 'active' : ''; ?>">
                            <div class="time-title">Selesai</div>
                            <span class="time-desc">Kegiatan telah terlaksana dengan baik.</span>
                            <div class="status-badge"><?php echo $badge4; ?></div>
                        </div>

                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
        // Ambil data booking dari PHP
        const bookings = <?php echo $json_bookings; ?>;

        let currDate = new Date();
        let currMonth = currDate.getMonth();
        let currYear = currDate.getFullYear();

        function renderCal() {
            const mNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
            document.getElementById("monthLabel").innerText = `${mNames[currMonth]} ${currYear}`;

            const fDay = new Date(currYear, currMonth, 1).getDay();
            const nDays = new Date(currYear, currMonth + 1, 0).getDate();
            const grid = document.getElementById("calendarGrid");
            grid.innerHTML = "";

            // Kotak kosong buat hari sebelum tanggal 1
            for (let i = 0; i < fDay; i++) grid.appendChild(document.createElement("div"));

            // Render Tanggal 1 sampai akhir bulan
            for (let d = 1; d <= nDays; d++) {
                let el = document.createElement("div");
                el.className = "cal-date";
                el.innerText = d;

                // Format YYYY-MM-DD
                let str = `${currYear}-${String(currMonth + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                let chk = new Date(str);
                let today = new Date();
                today.setHours(0, 0, 0, 0); // Reset jam biar bandingin tanggal aja

                // Cek status hari (Masa lalu / Hari ini)
                if (chk < today) el.classList.add("past");
                else if (chk.getTime() === today.getTime()) el.classList.add("today");

                // Filter booking di tanggal ini
                let bks = bookings.filter(b => b.start_time.startsWith(str));

                // Kalau ada booking, kasih warna
                if (bks.length > 0) {
                    el.classList.add("booked");
                }

                // --- PERBAIKAN DI SINI ---
                // Kita pasang fungsi KLIK ke SEMUA tanggal (kecuali masa lalu)
                // Biar tanggal kosong pun tetap bisa diklik & muncul 'Available'
                if (chk >= today) {
                    el.onclick = function() {
                        // Hapus seleksi lama
                        document.querySelectorAll('.cal-date').forEach(e => e.classList.remove('selected'));
                        // Tambah seleksi baru
                        this.classList.add('selected');
                        // Tampilkan detail (bks bisa kosong, gak masalah)
                        showDetails(str, bks);
                    };
                }

                grid.appendChild(el);
            }
        }

        function showDetails(dateStr, dayBookings) {
            // 1. Update Label Tanggal
            let dateObj = new Date(dateStr);
            let options = {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            };
            let niceDate = dateObj.toLocaleDateString('id-ID', options);
            document.getElementById("detailDateLabel").innerText = `SLOT WAKTU: ${niceDate}`;

            // 2. Tentukan Jam Operasional (08:00 - 16:00)
            const startHour = 8;
            const endHour = 16;

            let html = "";

            // 3. Loop Jam
            for (let h = startHour; h < endHour; h++) {
                let timeStart = h.toString().padStart(2, '0') + ":00";
                let timeEnd = (h + 1).toString().padStart(2, '0') + ":00";

                // Cek apa jam 'h' ini ada di bookingan?
                let bookingFound = dayBookings.find(item => {
                    let bookStart = parseInt(item.start_time.substring(11, 13));
                    let bookEnd = parseInt(item.end_time.substring(11, 13));
                    return h >= bookStart && h < bookEnd;
                });

                if (bookingFound) {
                    // Merah (Booked)
                    html += `
                    <div class="time-slot slot-booked">
                        <span class="slot-time">${timeStart} - ${timeEnd}</span>
                        <div class="text-end">
                            <span class="slot-status">Booked</span><br>
                            <small>${bookingFound.institution}</small>
                        </div>
                    </div>`;
                } else {
                    // Hijau (Available)
                    html += `
                    <div class="time-slot slot-free">
                        <span class="slot-time">${timeStart} - ${timeEnd}</span>
                        <span class="slot-status text-success">Available</span>
                    </div>`;
                }
            }

            document.getElementById("scheduleList").innerHTML = html;
        }

        function changeMonth(n) {
            currMonth += n;
            if (currMonth < 0) {
                currMonth = 11;
                currYear--;
            } else if (currMonth > 11) {
                currMonth = 0;
                currYear++;
            }
            renderCal();
            // Reset tampilan kanan
            document.getElementById("scheduleList").innerHTML = '<div class="no-sch">Pilih tanggal berwarna biru atau tanggal kosong untuk cek ketersediaan.</div>';
            document.getElementById("detailDateLabel").innerText = 'INFO TANGGAL';
        }

        // Jalankan pertama kali
        renderCal();
    </script>

</body>

</html>