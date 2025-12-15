<?php

/**
 * FILE: public/service_stapper.php
 * FITUR: Booking Ruang + Pinjam Alat (Tanpa Qty) + Upload + Tracking
 * UPDATES: Animated Stepper & Modern UI
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$database = new Database();
$db = $database->getConnection();

$page_title = 'Booking Form';

// --- 1. DATA PENDUKUNG ---

// A. Header Ruangan
$selected_room_id = isset($_GET['room_id']) ? $_GET['room_id'] : 1;
$stmt_header = $db->prepare("SELECT room_name FROM lab_rooms WHERE id_room = :id");
$stmt_header->execute([':id' => $selected_room_id]);
$data_header = $stmt_header->fetch(PDO::FETCH_ASSOC);
$header_nama_ruangan = $data_header ? $data_header['room_name'] : 'Laboratory';

// B. List Ruangan
$stmt_rooms = $db->query("SELECT * FROM lab_rooms ORDER BY room_name ASC");
$list_ruangan = $stmt_rooms->fetchAll(PDO::FETCH_ASSOC);

// C. List Alat
$stmt_tools = $db->query("SELECT * FROM equipments ORDER BY equipment_name ASC");
$list_alat = $stmt_tools->fetchAll(PDO::FETCH_ASSOC);


// --- 2. PROSES SUBMIT ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db->beginTransaction();

        // Ambil Data Booking Utama
        $name = htmlspecialchars(strip_tags($_POST['name']));
        $phone = htmlspecialchars(strip_tags($_POST['phone_number']));
        $institution = htmlspecialchars(strip_tags($_POST['institution']));
        $activity = htmlspecialchars(strip_tags($_POST['activity_name']));
        $r_id = $_POST['room_id'];

        $date_start = date('Y-m-d', strtotime($_POST['start_time']));
        $time_start = date('H:i:s', strtotime($_POST['start_time']));
        $date_end   = date('Y-m-d', strtotime($_POST['end_time']));
        $time_end   = date('H:i:s', strtotime($_POST['end_time']));
        $status = 'Pending';
        $booking_code = 'BK-' . date('Ymd') . '-' . rand(1000, 9999);

        // --- VALIDASI & UPLOAD FILE ---
        $file_name_db = null;
        if (isset($_FILES['booking_doc']) && $_FILES['booking_doc']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['booking_doc']['tmp_name'];
            $file_ori = $_FILES['booking_doc']['name'];
            $file_size = $_FILES['booking_doc']['size']; // bytes
            $file_ext = strtolower(pathinfo($file_ori, PATHINFO_EXTENSION));
            
            // 1. Validasi Ukuran (Max 500KB = 500 * 1024 bytes)
            if ($file_size > (500 * 1024)) {
                throw new Exception("File size too large. Maximum allowed is 500KB.");
            }

            // 2. Validasi Format
            $allowed_ext = ['pdf', 'jpg', 'jpeg', 'png'];
            if (!in_array($file_ext, $allowed_ext)) {
                throw new Exception("Invalid file format. Only PDF, JPG, JPEG, and PNG are allowed.");
            }

            $new_name = time() . '_' . uniqid() . '.' . $file_ext;
            $upload_dir = __DIR__ . '/../uploads/documents_booking/';
            
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            if (!move_uploaded_file($file_tmp, $upload_dir . $new_name)) {
                throw new Exception("Failed to upload file.");
            }
            
            $file_name_db = $new_name;
        }

        // Insert Booking Utama
        $sql_booking = "INSERT INTO booking (name, phone_number, institution, activity_name, room_id, date_start, time_start, date_end, time_end, status, document_file, booking_code) 
                        VALUES (:name, :phone, :inst, :act, :room, :ds, :ts, :de, :te, :status, :doc, :code)";
        $stmt = $db->prepare($sql_booking);
        $stmt->execute([
            ':name' => $name,
            ':phone' => $phone,
            ':inst' => $institution,
            ':act' => $activity,
            ':room' => $r_id,
            ':ds' => $date_start,
            ':ts' => $time_start,
            ':de' => $date_end,
            ':te' => $time_end,
            ':status' => $status,
            ':doc' => $file_name_db,
            ':code' => $booking_code
        ]);

        $booking_id = $db->lastInsertId();

        // Insert Detail Alat
        if (isset($_POST['tools']) && is_array($_POST['tools'])) {
            $sql_detail = "INSERT INTO detail_booking (booking_id, item_id) VALUES (:bid, :iid)";
            $stmt_detail = $db->prepare($sql_detail);

            foreach ($_POST['tools'] as $tool_id) {
                $stmt_detail->execute([':bid' => $booking_id, ':iid' => $tool_id]);
            }
        }

        $db->commit();

        header("Location: service_booking.php?code=" . $booking_code);
        exit;

    } catch (Exception $e) {
        if ($db->inTransaction()) $db->rollBack();
        echo "<script>alert('Error: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        exit;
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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">

    <style>
        :root {
            --primary-light: #f2f7ff;
            --text-main: #25396f;
            --text-muted: #7c8db5;
            --border-color: #dfe5f1;
        }

        body {
            background-color: #f2f7ff;
            color: var(--text-main);
        }

        .main-container {
            max-width: 850px;
            margin: 60px auto;
            background: #ffffff;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        /* Decorative Header */
        .main-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--primary-color), #6c5ce7);
        }

        .header-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .header-title h4 {
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .header-title p {
            color: var(--primary-color);
            background: var(--primary-light);
            display: inline-block;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* --- ANIMATED STEPPER STYLE --- */
        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 50px;
            position: relative;
            z-index: 1;
        }

        /* Garis Abu-abu (Background Line) */
        .stepper-wrapper::before {
            content: '';
            position: absolute;
            top: 20px; /* Center with circle height */
            left: 0;
            width: 100%;
            height: 4px;
            background: #e9ecef;
            z-index: -1;
            border-radius: 10px;
        }

        /* Garis Biru (Progress Line) - Width diatur via JS */
        .progress-line {
            position: absolute;
            top: 20px;
            left: 0;
            height: 4px;
            background: var(--primary-color);
            z-index: -1;
            border-radius: 10px;
            width: 0%; /* Default 0 */
            transition: width 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .step-item {
            position: relative;
            text-align: center;
            background: transparent; /* Transparan agar garis terlihat */
            width: 25%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .step-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #fff;
            border: 3px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #adb5bd;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
            transition: all 0.4s ease;
        }

        .step-text {
            font-size: 0.75rem;
            color: #adb5bd;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: 0.3s ease;
            background: #fff; /* Tutupi garis jika text panjang */
            padding: 0 5px;
        }

        /* Active State Animation (Pop/Bounce) */
        .step-item.active .step-circle {
            border-color: var(--primary-color);
            background: var(--primary-color);
            color: #fff;
            box-shadow: 0 0 0 5px var(--primary-light);
            animation: popIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .step-item.active .step-text {
            color: var(--primary-color);
            font-weight: 700;
            transform: translateY(2px);
        }

        /* Completed State */
        .step-item.completed .step-circle {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: #fff;
            animation: pulse 1s infinite;
        }
        
        .step-item.completed .step-text {
            color: var(--primary-color);
        }

        /* Checkmark Animation */
        .bi-check-lg {
            animation: spinCheck 0.4s ease-out;
        }

        /* Keyframes Animations */
        @keyframes popIn {
            0% { transform: scale(0.8); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        @keyframes spinCheck {
            from { transform: rotate(-90deg) scale(0); opacity: 0; }
            to { transform: rotate(0) scale(1); opacity: 1; }
        }
        
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Step Content Animation */
        .step-content {
            animation: slideUpFade 0.5s ease-out forwards;
        }

        /* --- END STEPPER STYLE --- */


        /* Forms */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            font-size: 0.95rem;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px var(--primary-light);
            transform: translateY(-2px); /* Slight lift */
        }

        /* Buttons */
        .btn-action {
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            letter-spacing: 0.3px;
        }
        
        .btn-action:active {
            transform: scale(0.95); /* Press effect */
        }

        .btn-prev {
            background-color: #f1f3f5;
            color: #636e72;
            border: none;
        }
        
        .btn-prev:hover {
            background-color: #e9ecef;
            color: #2d3436;
        }

        .btn-next {
            background-color: var(--primary-color);
            color: white;
            border: none;
            box-shadow: 0 4px 12px rgba(67, 94, 190, 0.3);
        }

        .btn-next:hover {
            color: white;
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(67, 94, 190, 0.4);
        }

        /* Tool List */
        .tool-list-container {
            max-height: 400px;
            overflow-y: auto;
            padding: 5px;
        }

        .tool-item {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.2s;
            cursor: pointer;
            background: #fff;
        }

        .tool-item:hover {
            border-color: var(--primary-color);
            background: var(--primary-light);
            transform: translateX(5px); /* Slide slightly */
        }

        .tool-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            background: #eee;
        }

        /* Upload Zone Modern */
        .upload-zone {
            border: 2px dashed #cfd8dc;
            border-radius: 12px;
            background: #fafafa;
            padding: 40px 20px;
            text-align: center;
            transition: 0.3s;
            position: relative;
        }

        .upload-zone:hover, .upload-zone.dragover {
            border-color: var(--primary-color);
            background: var(--primary-light);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 3rem;
            color: #b0bec5;
            margin-bottom: 15px;
            display: block;
            transition: 0.3s;
        }
        
        .upload-zone:hover .upload-icon {
            color: var(--primary-color);
            transform: scale(1.1) rotate(10deg);
        }

        .upload-input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-selected-name {
            font-weight: 600;
            color: var(--primary-color);
            margin-top: 10px;
            display: block;
            animation: popIn 0.3s ease;
        }

        /* Summary Box */
        .summary-box {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .sum-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.95rem;
            border-bottom: 1px dashed #e9ecef;
            padding-bottom: 15px;
        }
        
        .sum-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
            margin-bottom: 0;
        }

        .sum-label {
            color: var(--text-muted);
        }
        
        .sum-val {
            font-weight: 600;
            color: var(--text-main);
            text-align: right;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e0; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #a0aec0; }
    </style>
</head>

<body>

    <div class="container">
        <div class="main-container">

            <div class="header-title">
                <h4>Booking & Reservation</h4>
                <p class="mt-2"><i class="bi bi-geo-alt-fill me-1"></i> <?php echo htmlspecialchars($header_nama_ruangan); ?></p>
            </div>

            <div class="stepper-wrapper">
                <div class="progress-line" id="progressLine"></div>

                <div class="step-item active" id="stepIndicator1">
                    <div class="step-circle">1</div>
                    <div class="step-text">Identity</div>
                </div>
                <div class="step-item" id="stepIndicator2">
                    <div class="step-circle">2</div>
                    <div class="step-text">Schedule</div>
                </div>
                <div class="step-item" id="stepIndicator3">
                    <div class="step-circle">3</div>
                    <div class="step-text">Equipments</div>
                </div>
                <div class="step-item" id="stepIndicator4">
                    <div class="step-circle">4</div>
                    <div class="step-text">Confirmation</div>
                </div>
            </div>

            <form action="" method="POST" id="bookingForm" enctype="multipart/form-data">

                <div id="step1" class="step-content">
                    <div class="text-center mb-4">
                        <h5 class="fw-bold">Borrower Details</h5>
                        <p class="text-muted small">Please fill in your personal information correctly.</p>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Full Name</label>
                            <input type="text" id="inpName" name="name" class="form-control" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="number" id="inpPhone" name="phone_number" class="form-control" placeholder="e.g. 0812..." required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Institution / Organization</label>
                            <input type="text" id="inpInst" name="institution" class="form-control" placeholder="e.g. BEM Faculty of..." required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Selected Room</label>
                            <select name="room_id" id="inpRoom" class="form-select" required>
                                <?php foreach ($list_ruangan as $ruang): ?>
                                    <option value="<?php echo $ruang['id_room']; ?>" <?php echo ($selected_room_id == $ruang['id_room']) ? 'selected' : ''; ?>>
                                        <?php echo $ruang['room_name']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-5">
                        <a href="service.php" class="btn btn-action btn-prev text-decoration-none">Cancel</a>
                        <button type="button" class="btn btn-action btn-next" onclick="nextStep(2)">Next Step <i class="bi bi-arrow-right ms-1"></i></button>
                    </div>
                </div>

                <div id="step2" class="step-content" style="display: none;">
                    <div class="text-center mb-4">
                        <h5 class="fw-bold">Activity Schedule</h5>
                        <p class="text-muted small">Specify when you need to use the room.</p>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Activity Name / Purpose</label>
                        <input type="text" id="inpActivity" name="activity_name" class="form-control" placeholder="e.g. Weekly Meeting" required>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Start Date & Time</label>
                            <input type="datetime-local" id="inpStart" name="start_time" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">End Date & Time</label>
                            <input type="datetime-local" id="inpEnd" name="end_time" class="form-control" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-5">
                        <button type="button" class="btn btn-action btn-prev" onclick="prevStep(1)"><i class="bi bi-arrow-left ms-1"></i> Back</button>
                        <button type="button" class="btn btn-action btn-next" onclick="nextStep(3)">Next Step <i class="bi bi-arrow-right ms-1"></i></button>
                    </div>
                </div>

                <div id="step3" class="step-content" style="display: none;">
                    <div class="text-center mb-4">
                        <h5 class="fw-bold">Additional Equipment</h5>
                        <p class="text-muted small">Select the equipment you need (subject to availability).</p>
                    </div>

                    <?php
                    $available_items = array_filter($list_alat, function($item) {
                        return $item['status'] !== 'Unavailable';
                    });
                    $hasAvailable = count($available_items) > 0;
                    ?>

                    <div class="tool-list-container">
                        <?php if ($hasAvailable): ?>
                            <?php foreach ($available_items as $alat):
                                $id = $alat['id'];
                                $nama = $alat['equipment_name'];
                                $img = !empty($alat['image_name']) ? BASE_URL . 'uploads/equipments/' . $alat['image_name'] : 'https://placehold.co/50x50?text=Tool';
                            ?>
                                <label class="tool-item" for="tool_<?php echo $id; ?>">
                                    <div class="form-check">
                                        <input class="form-check-input tool-checkbox" type="checkbox" name="tools[]" value="<?php echo $id; ?>" id="tool_<?php echo $id; ?>" style="transform: scale(1.3);">
                                    </div>
                                    <img src="<?php echo $img; ?>" class="tool-img">
                                    <div class="ms-2">
                                        <span class="fw-bold d-block text-dark"><?php echo htmlspecialchars($nama); ?></span>
                                        <small class="badge bg-success bg-opacity-10 text-success px-2 py-1 rounded-pill" style="font-size: 0.65rem;">Available</small>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center py-4 border-0 bg-light">
                                <i class="bi bi-box-seam display-4 text-muted opacity-50"></i>
                                <h6 class="fw-bold mt-3 text-muted">No Equipment Available</h6>
                                <small class="text-muted">Currently all items are unavailable.</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between mt-5">
                        <button type="button" class="btn btn-action btn-prev" onclick="prevStep(2)"><i class="bi bi-arrow-left ms-1"></i> Back</button>
                        <button type="button" class="btn btn-action btn-next" onclick="nextStep(4)">Next Step <i class="bi bi-arrow-right ms-1"></i></button>
                    </div>
                </div>

                <div id="step4" class="step-content" style="display: none;">
                    <div class="text-center mb-4">
                        <h5 class="fw-bold">Finalize Booking</h5>
                        <p class="text-muted small">Upload your ID and review your request.</p>
                    </div>

                    <div class="mb-4">
                        <div class="upload-zone" id="uploadZone">
                            <input type="file" name="booking_doc" id="inpFile" class="upload-input" accept=".pdf,.jpg,.jpeg,.png" required onchange="validateFile(this)">
                            <i class="bi bi-cloud-arrow-up upload-icon"></i>
                            <h6 class="fw-bold mb-1">Click or Drag ID Card Here</h6>
                            <p class="text-muted small mb-1">Upload KTP/SIM/Student Card</p>
                            
                            <div class="badge bg-warning bg-opacity-10 text-white text-wrap mt-2 p-2">
                                <i class="bi bi-info-circle me-1"></i> Max size: 500KB. Allowed: PDF, JPG, JPEG, PNG
                            </div>
                            
                            <span id="fileNameDisplay" class="file-selected-name"></span>
                        </div>
                    </div>

                    <div class="summary-box mb-4">
                        <h6 class="fw-bold mb-3 text-uppercase text-muted" style="font-size: 0.75rem; letter-spacing: 1px;">Request Summary</h6>
                        <div class="sum-row"><span class="sum-label">Room</span> <span class="sum-val" id="sumRoom">-</span></div>
                        <div class="sum-row"><span class="sum-label">Applicant</span> <span class="sum-val" id="sumName">-</span></div>
                        <div class="sum-row"><span class="sum-label">Activity</span> <span class="sum-val" id="sumActivity">-</span></div>
                        <div class="sum-row"><span class="sum-label">Time</span> <span class="sum-val" id="sumTime">-</span></div>
                        <div class="mt-3 pt-3 border-top">
                            <span class="sum-label d-block mb-2">Equipments:</span>
                            <div class="sum-val text-start" id="sumTools" style="font-size: 0.9rem; line-height: 1.6;">None</div>
                        </div>
                    </div>

                    <div class="form-check mb-4 px-5 py-3 bg-white border rounded">
                        <input class="form-check-input" type="checkbox" id="agreeCheckFinal" style="margin-top: 0.3em;">
                        <label class="form-check-label small text-muted" for="agreeCheckFinal">
                            I declare that the data provided is correct and I agree to the laboratory rules.
                        </label>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-action btn-prev" onclick="prevStep(3)"><i class="bi bi-arrow-left ms-1"></i> Back</button>
                        <button type="submit" id="btnSubmitFinal" class="btn btn-action btn-next" disabled>Submit Request <i class="bi bi-send ms-1"></i></button>
                    </div>
                </div>

            </form>
        </div>
    </div>
    
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script>
        // File Validation Logic
        function validateFile(input) {
            const file = input.files[0];
            const display = document.getElementById('fileNameDisplay');
            
            if (file) {
                const maxSize = 500 * 1024; // 500KB
                const allowedTypes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];

                if (!allowedTypes.includes(file.type)) {
                    alert('Invalid file format! Please upload PDF, JPG, or PNG only.');
                    input.value = '';
                    display.innerText = '';
                    return;
                }

                if (file.size > maxSize) {
                    alert('File is too large! Maximum size is 500KB.');
                    input.value = '';
                    display.innerText = '';
                    return;
                }

                display.innerText = 'Selected: ' + file.name;
            } else {
                display.innerText = '';
            }
        }

        function showStep(s) {
            // 1. Hide all contents
            document.querySelectorAll('.step-content').forEach(el => {
                el.style.display = 'none';
                el.classList.remove('slide-up'); // Reset animation class if needed
            });
            
            // 2. Show current content with display block
            const currentStep = document.getElementById('step' + s);
            currentStep.style.display = 'block';
            
            // 3. Update Stepper Indicator & Line
            updateStepperUI(s);

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function updateStepperUI(stepNumber) {
            const totalSteps = 4;
            
            // Update Line Width
            // Logic: 
            // Step 1: 0%
            // Step 2: 33%
            // Step 3: 66%
            // Step 4: 100%
            const progressPercentage = ((stepNumber - 1) / (totalSteps - 1)) * 100;
            document.getElementById('progressLine').style.width = progressPercentage + '%';

            // Update Circles
            for (let i = 1; i <= totalSteps; i++) {
                let el = document.getElementById('stepIndicator' + i);
                
                // Reset classes
                el.classList.remove('active', 'completed');

                if (i < stepNumber) {
                    el.classList.add('completed');
                    el.querySelector('.step-circle').innerHTML = '<i class="bi bi-check-lg"></i>';
                } else if (i === stepNumber) {
                    el.classList.add('active');
                    el.querySelector('.step-circle').innerHTML = i;
                } else {
                    el.querySelector('.step-circle').innerHTML = i;
                }
            }
        }

        function nextStep(t) {
            // Validation
            if (t === 2) {
                if(!document.getElementById('inpName').value || !document.getElementById('inpPhone').value || !document.getElementById('inpInst').value) {
                    alert("Please complete all personal details!");
                    return;
                }
            }
            if (t === 3) {
                if(!document.getElementById('inpActivity').value || !document.getElementById('inpStart').value || !document.getElementById('inpEnd').value) {
                    alert("Please complete activity name and schedule!");
                    return;
                }
            }

            if (t === 4) {
                // Populate Summary
                let sel = document.getElementById('inpRoom');
                document.getElementById('sumRoom').innerText = sel.options[sel.selectedIndex].text;
                document.getElementById('sumName').innerText = document.getElementById('inpName').value;
                document.getElementById('sumActivity').innerText = document.getElementById('inpActivity').value;

                let s = document.getElementById('inpStart').value.replace('T', ' ');
                let e = document.getElementById('inpEnd').value.replace('T', ' ');
                document.getElementById('sumTime').innerText = s + ' \n s.d. \n ' + e;

                // Tools Logic
                let checkedBoxes = document.querySelectorAll('.tool-checkbox:checked');
                let toolNames = [];
                checkedBoxes.forEach(function(cb) {
                    let name = cb.closest('.tool-item').querySelector('span.fw-bold').innerText;
                    toolNames.push(`<i class="bi bi-check2-circle text-success me-1"></i> ${name}`);
                });

                let resultTools = document.getElementById('sumTools');
                if (toolNames.length > 0) {
                    resultTools.innerHTML = toolNames.join('<br>');
                } else {
                    resultTools.innerHTML = '<span class="text-muted fst-italic">No equipment selected</span>';
                }
            }
            showStep(t);
        }

        function prevStep(t) {
            showStep(t);
        }

        document.getElementById('agreeCheckFinal').addEventListener('change', function() {
            document.getElementById('btnSubmitFinal').disabled = !this.checked;
        });

        // Drag and Drop Visual Effect
        const dropZone = document.getElementById('uploadZone');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            dropZone.classList.add('dragover');
        }

        function unhighlight(e) {
            dropZone.classList.remove('dragover');
        }
    </script>

</body>
</html>