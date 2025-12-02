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
$query_all_schedule = "SELECT institution, start_time, end_time, name, activity_name 
                       FROM booking 
                       WHERE status IN ('Disetujui', 'Pending', 'Approved') 
                       ORDER BY start_time ASC";
$stmt_all = $db->prepare($query_all_schedule);
$stmt_all->execute();
$all_bookings = $stmt_all->fetchAll(PDO::FETCH_ASSOC);
$json_bookings = json_encode($all_bookings);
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
        .service-hero { background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%); 
            color: var(--text-light); 
            padding-top: 8rem; 
            padding-bottom: 5rem; 
            position: relative; 
            overflow: hidden; 
        }

        .badge-hero { 
            background: rgba(255,255,255,0.2); 
            border: 1px solid rgba(255,255,255,0.4); 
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
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            overflow: hidden; 
            border: 1px solid #f0f0f0; 
            margin-top: 20px; 
            position: relative; 
            z-index: 10;
            padding-bottom: 40px; /* Ruang bawah */
        }

        /* --- BAGIAN ATAS: FOTO & INFO --- */
        .top-section { 
            display: flex; 
            flex-wrap: wrap; 
        }
        
        /* Kiri: Foto */
        .room-image-col { width: 50%; 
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
            box-shadow: 0 4px 20px rgba(0,0,0,0.06); 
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
            box-shadow: 0 3px 8px rgba(57,103,248,0.3); 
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
            box-shadow: 0 5px 15px rgba(57,103,248,0.3); 
        }
        .btn-book:disabled { 
            background: #e5e7eb; 
            color: #9ca3af; 
            cursor: not-allowed; 
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .room-image-col, .room-details-col { width: 100%; }
            .room-image-col { min-height: 300px; }
            .cal-layout { flex-direction: column; }
            .cal-right-col { border-left: none; border-top: 1px solid #eee; padding-left: 0; padding-top: 20px; }
        }

        /* Form Animation */
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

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
            background-color: #f0fdf4; /* Hijau Muda */
            border-color: #bbf7d0;
            color: #166534;
        }

        /* Slot Terisi (Booked) */
        .slot-booked {
            background-color: #fef2f2; /* Merah Muda */
            border-color: #fecaca;
            color: #991b1b;
            opacity: 0.8; /* Agak pudar sesuai request */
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
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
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
        .step-text { font-size: 0.75rem; color: #999; font-weight: 600; }

        /* Step Aktif & Selesai */
        .step-item.active .step-circle { border-color: var(--primary-color); background: var(--primary-color); color: #fff; }
        .step-item.active .step-text { color: var(--primary-color); }
        .step-item.completed .step-circle { background: var(--primary-dark); border-color: var(--primary-dark); color: #fff; }

        /* Tombol Navigasi Form */
        .form-actions { display: flex; justify-content: space-between; margin-top: 20px; }
        .btn-prev { background: #f1f1f1; color: #555; padding: 8px 20px; border-radius: 50px; border: none; font-weight: 600; transition:0.3s; }
        .btn-prev:hover { background: #e0e0e0; }

        /* Kotak Summary */
        .summary-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 15px; margin-bottom: 20px; }
        .sum-row { display: flex; justify-content: space-between; margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 8px; font-size: 0.9rem; }
        .sum-row:last-child { border: none; margin: 0; padding: 0; }
        .sum-val { font-weight: 700; color: #333; text-align: right; } 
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
                            <div class="col-6"><ul class="facility-list"><?php if(count($col1) > 0) foreach($col1 as $fac) echo "<li><i class='bi bi-check-lg'></i> <span class='qty-badge'>".$fac['quantity']."</span> ".htmlspecialchars($fac['facility_name'])."</li>"; ?></ul></div>
                            <div class="col-6"><ul class="facility-list"><?php if(count($col2) > 0) foreach($col2 as $fac) echo "<li><i class='bi bi-check-lg'></i> <span class='qty-badge'>".$fac['quantity']."</span> ".htmlspecialchars($fac['facility_name'])."</li>"; ?></ul></div>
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
                                <div class="cal-days"><div>Mn</div><div>Sn</div><div>Sl</div><div>Rb</div><div>Km</div><div>Jm</div><div>Sb</div></div>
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

    <?php include __DIR__ . '/../includes/footer.php'; ?>

    <script>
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

            for (let i = 0; i < fDay; i++) grid.appendChild(document.createElement("div"));

            for (let d = 1; d <= nDays; d++) {
                let el = document.createElement("div");
                el.className = "cal-date"; el.innerText = d;
                let str = `${currYear}-${String(currMonth + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
                let chk = new Date(str);
                let today = new Date(); today.setHours(0,0,0,0);

                if (chk < today) el.classList.add("past");
                else if (chk.getTime() === today.getTime()) el.classList.add("today");

                let bks = bookings.filter(b => b.start_time.startsWith(str));
                if (bks.length > 0) {
                    el.classList.add("booked");
                    el.onclick = function() {
                        document.querySelectorAll('.cal-date').forEach(e => e.classList.remove('selected'));
                        this.classList.add('selected');
                        showDetails(str, bks);
                    };
                }
                grid.appendChild(el);
            }
        }

        // GANTI FUNGSI showDetails YANG LAMA DENGAN INI:

        function showDetails(dateStr, dayBookings) {
            // 1. Update Label Tanggal
            let dateObj = new Date(dateStr);
            let options = { day: 'numeric', month: 'long', year: 'numeric' };
            let niceDate = dateObj.toLocaleDateString('id-ID', options);
            document.getElementById("detailDateLabel").innerText = `SLOT WAKTU: ${niceDate}`;

            // 2. Tentukan Jam Operasional (Misal 08:00 - 16:00)
            const startHour = 8; 
            const endHour = 16; 
            
            let html = "";

            // 3. Loop dari Jam Mulai sampai Jam Selesai
            for (let h = startHour; h < endHour; h++) {
                // Format Jam (misal "08:00 - 09:00")
                let timeStart = h.toString().padStart(2, '0') + ":00";
                let timeEnd = (h + 1).toString().padStart(2, '0') + ":00";
                
                // Cek apakah jam 'h' ini ada di dalam range booking manapun
                // Logika: Jam sekarang (h) harus >= Jam Mulai Booking DAN < Jam Selesai Booking
                let bookingFound = dayBookings.find(item => {
                    let bookStart = parseInt(item.start_time.substring(11, 13)); // Ambil jam (misal 10)
                    let bookEnd = parseInt(item.end_time.substring(11, 13));     // Ambil jam (misal 12)
                    return h >= bookStart && h < bookEnd;
                });

                // 4. Tentukan Tampilan (Warna & Teks)
                if (bookingFound) {
                    // Jika Kena Booking -> Warna Merah/Pudar
                    html += `
                    <div class="time-slot slot-booked">
                        <span class="slot-time">${timeStart} - ${timeEnd}</span>
                        <div class="text-end">
                            <span class="slot-status">Booked</span><br>
                            <small>${bookingFound.institution}</small>
                        </div>
                    </div>`;
                } else {
                    // Jika Kosong -> Warna Hijau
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
            if (currMonth < 0) { currMonth = 11; currYear--; }
            else if (currMonth > 11) { currMonth = 0; currYear++; }
            renderCal();
            document.getElementById("scheduleList").innerHTML = '<div class="no-sch">Pilih tanggal biru.</div>';
            document.getElementById("detailDateLabel").innerText = 'INFO TGL ...';
        }

        renderCal();

        // Form Toggle
        const cb = document.getElementById('agreeTerms');
        const btn = document.getElementById('btnBook');
        cb.addEventListener('change', function() { btn.disabled = !this.checked; });
        
        function showForm() { 
            document.getElementById('infoSection').style.display='none'; 
            document.getElementById('calendarSection').style.display='none'; // Sembunyikan kalender pas booking
            document.getElementById('formSection').style.display='block'; 
        }
        function showInfo() { 
            document.getElementById('formSection').style.display='none'; 
            document.getElementById('infoSection').style.display='block';
            document.getElementById('calendarSection').style.display='block'; // Munculkan lagi
        }
    </script>

</body>
</html>