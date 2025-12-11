<?php

/**
 * FILE: public/service_stapper.php
 * FITUR: Booking Ruang + Pinjam Alat (Tanpa Qty) + Upload + Tracking
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';

$database = new Database();
$db = $database->getConnection();

// --- 1. DATA PENDUKUNG ---

// A. Header Ruangan
$selected_room_id = isset($_GET['room_id']) ? $_GET['room_id'] : 1;
$stmt_header = $db->prepare("SELECT room_name FROM lab_rooms WHERE id_room = :id");
$stmt_header->execute([':id' => $selected_room_id]);
$data_header = $stmt_header->fetch(PDO::FETCH_ASSOC);
// Translated: Laboratorium -> Laboratory
$header_nama_ruangan = $data_header ? $data_header['room_name'] : 'Laboratory';

// B. List Ruangan
$stmt_rooms = $db->query("SELECT * FROM lab_rooms ORDER BY room_name ASC");
$list_ruangan = $stmt_rooms->fetchAll(PDO::FETCH_ASSOC);

// C. List Alat (Hanya dari tabel equipments)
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

        // Upload File
        $file_name_db = null;
        if (isset($_FILES['booking_doc']) && $_FILES['booking_doc']['error'] === UPLOAD_ERR_OK) {
            $file_tmp = $_FILES['booking_doc']['tmp_name'];
            $file_ori = $_FILES['booking_doc']['name'];
            $file_ext = strtolower(pathinfo($file_ori, PATHINFO_EXTENSION));
            $new_name = time() . '_' . uniqid() . '.' . $file_ext;
            $upload_dir = __DIR__ . '/../uploads/documents_booking/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            move_uploaded_file($file_tmp, $upload_dir . $new_name);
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

        // Insert Detail Alat (Hanya ID, tanpa Qty)
        if (isset($_POST['tools']) && is_array($_POST['tools'])) {
            $sql_detail = "INSERT INTO detail_booking (booking_id, item_id) VALUES (:bid, :iid)";
            $stmt_detail = $db->prepare($sql_detail);

            foreach ($_POST['tools'] as $tool_id) {
                // Langsung simpan ID alat yang dicentang
                $stmt_detail->execute([':bid' => $booking_id, ':iid' => $tool_id]);
            }
        }

        $db->commit();

        header("Location: service_booking.php?code=" . $booking_code);
        exit;
    } catch (Exception $e) {
        $db->rollBack();
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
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
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            border-top: 5px solid var(--primary-color);
        }

        .header-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .header-title h4 {
            color: #333;
            font-weight: 700;
            margin-bottom: 5px;
        }

        /* Stepper */
        .stepper-wrapper {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            position: relative;
            padding: 0 10px;
        }

        .stepper-wrapper::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 10%;
            width: 80%;
            height: 3px;
            background: #e0e0e0;
            z-index: 0;
        }

        .step-item {
            position: relative;
            z-index: 1;
            text-align: center;
            width: 25%;
        }

        .step-circle {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #fff;
            border: 3px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px auto;
            font-size: 1.1rem;
            color: #ccc;
            transition: 0.3s;
            font-weight: bold;
        }

        .step-text {
            font-size: 0.8rem;
            color: #999;
            font-weight: 600;
        }

        .step-item.active .step-circle {
            border-color: var(--primary-color);
            background: var(--primary-color);
            color: #fff;
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.4);
        }

        .step-item.active .step-text {
            color: var(--primary-color);
        }

        .step-item.completed .step-circle {
            border-color: var(--primary-color);
            background: #fff;
            color: var(--primary-color);
        }

        .form-control,
        .form-select {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ced4da;
            margin-bottom: 5px;
        }

        .btn-action {
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-prev {
            background-color: #e2e6ea;
            color: #495057;
            border: none;
        }

        .btn-next {
            background-color: var(--primary-color);
            color: white;
            border: none;
        }

        .summary-box {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 12px;
            border: 1px dashed #ced4da;
        }

        .sum-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.95rem;
        }

        .sum-val {
            font-weight: bold;
            color: #333;
            text-align: right;
        }

        .upload-area {
            border: 2px dashed #ced4da;
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            background: #fdfdfd;
            margin-bottom: 20px;
        }

        /* List Alat Simpel */
        .tool-item {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.2s;
            cursor: pointer;
        }

        .tool-item:hover {
            background: #f8f9fa;
            border-color: #dee2e6;
        }

        .tool-img {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 6px;
            background: #eee;
        }

        /* Sembunyikan checkbox asli, kita mainkan style di label */
        .tool-checkbox {
            transform: scale(1.3);
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="main-container">

            <div class="header-title">
                <h4>Borrowing Form</h4>
                <p class="text-primary"><i class="bi bi-building"></i> <?php echo htmlspecialchars($header_nama_ruangan); ?></p>
            </div>

            <div class="stepper-wrapper">
                <div class="step-item active" id="stepIndicator1">
                    <div class="step-circle">1</div>
                    <div class="step-text">Personal Details</div>
                </div>
                <div class="step-item" id="stepIndicator2">
                    <div class="step-circle">2</div>
                    <div class="step-text">Time & Activity</div>
                </div>
                <div class="step-item" id="stepIndicator3">
                    <div class="step-circle">3</div>
                    <div class="step-text">Equipment</div>
                </div>
                <div class="step-item" id="stepIndicator4">
                    <div class="step-circle">4</div>
                    <div class="step-text">Confirmation</div>
                </div>
            </div>

            <form action="" method="POST" id="bookingForm" enctype="multipart/form-data">

                <div id="step1" class="step-content">
                    <h5 class="mb-4 text-primary fw-bold">Borrower Details</h5>
                    <p class="text-muted small mb-4">Please complete your personal and institutional data for verification and record-keeping purposes.</p>
                    <div class="mb-3"><label class="small">Full Name</label><input type="text" id="inpName" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="small">WhatsApp Number</label><input type="number" id="inpPhone" name="phone_number" class="form-control" required></div>
                    <div class="mb-3"><label class="small">Institution</label><input type="text" id="inpInst" name="institution" class="form-control" required></div>
                    <div class="mb-3"><label class="small">Room</label>
                        <select name="room_id" id="inpRoom" class="form-select" required>
                            <?php foreach ($list_ruangan as $ruang): ?>
                                <option value="<?php echo $ruang['id_room']; ?>" <?php echo ($selected_room_id == $ruang['id_room']) ? 'selected' : ''; ?>><?php echo $ruang['room_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <a href="service.php" class="btn btn-action btn-prev text-decoration-none">Cancel</a>
                        <button type="button" class="btn btn-action btn-next" onclick="nextStep(2)">Next <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                <div id="step2" class="step-content" style="display: none;">
                    <h5 class="mb-4 text-primary fw-bold">Time & Activity Settings</h5>
                    <p class="text-muted small mb-4">Specify the name of the activity and the period of room usage you require.</p>
                    <div class="mb-3"><label class="small">Activity Name</label><input type="text" id="inpActivity" name="activity_name" class="form-control" required></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="small">Start</label><input type="datetime-local" id="inpStart" name="start_time" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label class="small">End</label><input type="datetime-local" id="inpEnd" name="end_time" class="form-control" required></div>
                    </div>
                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-action btn-prev" onclick="prevStep(1)"><i class="bi bi-arrow-left"></i> Back</button>
                        <button type="button" class="btn btn-action btn-next" onclick="nextStep(3)">Next <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                <div id="step3" class="step-content" style="display: none;">
                    <h5 class="mb-4 text-primary fw-bold">Equipment Borrowing Request</h5>
                    <p class="text-muted small mb-4">If you require supporting equipment, please check the items from the list below. Availability will be confirmed by the Admin.</p>
                    <div style="max-height: 350px; overflow-y: auto; padding-right: 5px;">
                        <?php if (count($list_alat) > 0): ?>
                            <?php foreach ($list_alat as $alat):
                                $id = $alat['id'];
                                $nama = $alat['equipment_name'];
                                // Translated: Alat -> Equipment
                                $img = !empty($alat['image_name']) ? BASE_URL . 'uploads/equipments/' . $alat['image_name'] : 'https://placehold.co/50x50?text=Equipment';
                            ?>
                                <label class="tool-item" for="tool_<?php echo $id; ?>">
                                    <input class="form-check-input tool-checkbox" type="checkbox" name="tools[]" value="<?php echo $id; ?>" id="tool_<?php echo $id; ?>">
                                    <img src="<?php echo $img; ?>" class="tool-img">
                                    <div>
                                        <span class="fw-bold d-block"><?php echo htmlspecialchars($nama); ?></span>
                                        <small class="text-muted">Condition: <?php echo $alat['condition']; ?></small>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted">No equipment data.</div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="button" class="btn btn-action btn-prev" onclick="prevStep(2)"><i class="bi bi-arrow-left"></i> Back</button>
                        <button type="button" class="btn btn-action btn-next" onclick="nextStep(4)">Next <i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>

                <div id="step4" class="step-content" style="display: none;">
                    <h6 class="mb-4 text-muted border-bottom pb-2">Upload & Confirmation</h6>
                    <div class="upload-area">
                        <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>
                        <p class="text-muted small mb-2 fw-bold">Upload Letter/Student ID</p>
                        <div class="mt-2"><input type="file" name="booking_doc" id="inpFile" class="form-control" accept=".pdf,.jpg,.png" required></div>
                    </div>
                    <div class="summary-box">
                        <h6 class="fw-bold mb-3">Summary</h6>
                        <div class="sum-row"><span>Room</span> <span class="sum-val text-primary" id="sumRoom">-</span></div>
                        <div class="sum-row"><span>Name</span> <span class="sum-val" id="sumName">-</span></div>
                        <div class="sum-row"><span>Time</span> <span class="sum-val" id="sumTime">-</span></div>
                        <hr>
                        <div class="sum-row"><span>Equipment Borrowed</span> <span class="sum-val" id="sumTools">None</span></div>
                    </div>
                    <div class="form-check my-4 p-3 bg-light rounded border">
                        <input class="form-check-input" type="checkbox" id="agreeCheckFinal">
                        <label class="form-check-label small mb-0" for="agreeCheckFinal">Data is correct.</label>
                    </div>
                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-action btn-prev" onclick="prevStep(3)"><i class="bi bi-arrow-left"></i> Back</button>
                        <button type="submit" id="btnSubmitFinal" class="btn btn-action btn-next" disabled>Send Booking</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/js/main.js"> </script>
    <script>
        function showStep(s) {
            document.querySelectorAll('.step-content').forEach(el => el.style.display = 'none');
            document.getElementById('step' + s).style.display = 'block';
            for (let i = 1; i <= 4; i++) {
                let el = document.getElementById('stepIndicator' + i);
                el.className = 'step-item ' + (i < s ? 'completed' : (i === s ? 'active' : ''));
                el.querySelector('.step-circle').innerHTML = (i < s ? '<i class="bi bi-check-lg"></i>' : i);
            }
        }

        function nextStep(t) {
            // Translated: Lengkapi data!
            if (t === 2 && !document.getElementById('inpName').value) return alert("Complete the data!");
            // Translated: Lengkapi waktu!
            if (t === 3 && !document.getElementById('inpActivity').value) return alert("Complete the time!");

            if (t === 4) {
                // 1. Data Room, Name, Time (Biarkan standar)
                let sel = document.getElementById('inpRoom');
                document.getElementById('sumRoom').innerText = sel.options[sel.selectedIndex].text;
                document.getElementById('sumName').innerText = document.getElementById('inpName').value;
                
                let s = document.getElementById('inpStart').value.replace('T', ' ');
                let e = document.getElementById('inpEnd').value.replace('T', ' ');
                document.getElementById('sumTime').innerText = s + ' to ' + e.substring(11);

                // 2. Data ALAT (Perbaikan Logic)
                let checkedBoxes = document.querySelectorAll('.tool-checkbox:checked');
                let toolNames = [];
                checkedBoxes.forEach(function(cb) {
                    let name = cb.closest('.tool-item').querySelector('span.fw-bold').innerText;
                    toolNames.push(name);
                });

                let resultTools = document.getElementById('sumTools');

                if (toolNames.length > 0) {
                    // PENTING: Gunakan <br> untuk Enter, dan innerHTML supaya terbaca
                    resultTools.innerHTML = toolNames.join('<br>'); 
                } else {
                    resultTools.innerHTML = "None";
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
    </script>

</body>

</html>