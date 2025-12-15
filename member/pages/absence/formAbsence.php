<?php
/**
 * FILE: member/pages/absence/formAbsence.php
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AbsenceController.php';

$member_id = $_SESSION['member_id'] ?? null;
$type = $_GET['type'] ?? '';

// Validation
$valid_types = ['CheckIn', 'CheckOut'];
if (!in_array($type, $valid_types)) {
    redirect('member/pages/absence/index.php');
}

$controller = new AbsenceController();

// Handle Post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->submitAttendance($member_id, $type);
}

$page_title = $type . ' Attendance';
include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3><?php echo $type; ?></h3>
</div>

<section class="section">
    <div class="card">
        <div class="card-body">
            <form id="absenceForm" method="POST" action="">
                
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                <input type="hidden" name="photo_data" id="photo_data">

                <div class="row justify-content-center">
                    <div class="col-md-6 text-center">
                        
                        <div class="mb-3">
                            <label class="form-label">Take Photo</label>
                            <div id="camera-container" class="bg-dark rounded d-flex align-items-center justify-content-center" style="height: 300px; overflow:hidden;">
                                <video id="video" autoplay playsinline style="width: 100%; height: 100%; object-fit: cover;"></video>
                                <canvas id="canvas" style="display:none;"></canvas>
                                <img id="photo-preview" style="display:none; width: 100%; height: 100%; object-fit: cover;" />
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="button" id="btn-capture" class="btn btn-warning">
                                <i class="bi bi-camera"></i> Capture Photo
                            </button>
                            <button type="button" id="btn-retake" class="btn btn-secondary" style="display:none;">
                                <i class="bi bi-arrow-counterclockwise"></i> Retake
                            </button>
                        </div>

                        <div class="alert alert-info" id="location-status">
                            <span class="spinner-border spinner-border-sm" role="status"></span> Getting Location...
                        </div>

                        <button type="submit" id="btn-submit" class="btn btn-primary btn-lg w-100" disabled>
                            Submit <?php echo $type; ?>
                        </button>

                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    // --- 1. Geolocation ---
    const latInput = document.getElementById('latitude');
    const longInput = document.getElementById('longitude');
    const locStatus = document.getElementById('location-status');
    const submitBtn = document.getElementById('btn-submit');

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                latInput.value = position.coords.latitude;
                longInput.value = position.coords.longitude;
                locStatus.className = 'alert alert-success';
                locStatus.innerHTML = `<i class="bi bi-geo-alt"></i> Location Locked: ${position.coords.latitude.toFixed(4)}, ${position.coords.longitude.toFixed(4)}`;
                checkReady();
            },
            (error) => {
                locStatus.className = 'alert alert-danger';
                locStatus.innerHTML = 'Location Access Denied or Error. Please enable GPS.';
            }
        );
    } else {
        locStatus.innerHTML = 'Geolocation is not supported by this browser.';
    }

    // --- 2. Camera ---
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const photoPreview = document.getElementById('photo-preview');
    const btnCapture = document.getElementById('btn-capture');
    const btnRetake = document.getElementById('btn-retake');
    const photoDataInput = document.getElementById('photo_data');
    let streamReference;

    // Start Camera
    async function startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
            video.srcObject = stream;
            streamReference = stream;
        } catch (err) {
            alert("Error accessing camera: " + err);
        }
    }
    startCamera();

    btnCapture.addEventListener('click', () => {
        // Draw video to canvas
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        
        // Convert to Base64
        const dataUrl = canvas.toDataURL('image/png');
        photoDataInput.value = dataUrl;

        // UI Changes
        photoPreview.src = dataUrl;
        video.style.display = 'none';
        photoPreview.style.display = 'block';
        btnCapture.style.display = 'none';
        btnRetake.style.display = 'block';
        
        checkReady();
    });

    btnRetake.addEventListener('click', () => {
        photoDataInput.value = '';
        video.style.display = 'block';
        photoPreview.style.display = 'none';
        btnCapture.style.display = 'block';
        btnRetake.style.display = 'none';
        checkReady();
    });

    // --- 3. Submit Enable Logic ---
    function checkReady() {
        // Submit enabled only if Location AND Photo are present
        if (latInput.value !== '' && photoDataInput.value !== '') {
            submitBtn.disabled = false;
        } else {
            submitBtn.disabled = true;
        }
    }
</script>

<?php include __DIR__ . '/../../../includes/member_footer.php'; ?>