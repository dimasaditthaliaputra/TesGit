<?php

/**
 * FILE: member/pages/absence/index.php
 */
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/AbsenceController.php';

// Simulate Logged In Member ID
$member_id = $_SESSION['member_id'] ?? null;

$page_title = 'Attendance';
$controller = new AbsenceController();
$state = $controller->getDashboardState($member_id);

include __DIR__ . '/../../../includes/member_header.php';
?>

<style>
    /* --- Minimalist Theme Variables --- */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap');

    :root {
        --danger-color: #ff7976;
        --text-main: #1f2937;
        --text-muted: #9ca3af;
        --card-bg: #ffffff;
        --body-bg: #f3f4f6;
        --radius-card: 16px;
        --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.05);
        --shadow-hover: 0 15px 35px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--body-bg);
    }

    h1,
    h2,
    h3,
    h4 {
        font-family: 'Poppins', sans-serif;
        color: var(--text-main);
    }

    /* --- Card Styling --- */
    .minimal-card {
        background: var(--card-bg);
        border: none;
        border-radius: var(--radius-card);
        box-shadow: var(--shadow-soft);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
        overflow: hidden;
        position: relative;
    }

    .minimal-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    /* --- Clock Section --- */
    .clock-display {
        font-family: 'Poppins', sans-serif;
        font-size: 3.5rem;
        font-weight: 600;
        color: var(--primary-color);
        line-height: 1;
        letter-spacing: -1px;
    }

    .date-display {
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
    }

    /* --- Buttons --- */
    .btn-action {
        padding: 15px 30px;
        border-radius: 50px;
        /* Pill shape */
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .btn-action:hover {
        transform: scale(1.02);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-check-in {
        background: var(--primary-color);
        color: white;
        transition: all 0.3s ease-in-out;
    }

    .btn-check-in:hover {
        background: var(--primary-dark);
        color: white;
    }

    .btn-check-out {
        background: linear-gradient(135deg, #ff7976, #e85f5c);
        color: white;
    }

    /* --- Right Column Decor --- */
    .history-icon-bg {
        width: 60px;
        height: 60px;
        background-color: rgba(67, 94, 190, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }

    .status-alert {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 1rem;
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .text-primary {
        color: var(--primary-color) !important;
    }

    .btn-outline-primary {
        border-color: var(--primary-color);
        color: var(--primary-color);
    }

    .btn-outline-primary:hover {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: var(--text-light);
    }
</style>

<div class="page-heading mb-4">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold m-0">My Attendance</h3>
            <p class="text-muted small m-0 mt-1">Track your daily presence and work hours.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-md-end mb-0 bg-transparent p-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page">Attendance</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="page-content mb-4">
    <div class="row g-4">

        <div class="col-12 col-md-7 col-lg-6">
            <div class="minimal-card  border p-5 text-center d-flex flex-column justify-content-center align-items-center">

                <div class="mb-4">
                    <div class="date-display mb-2"><?php echo date('l, d F Y'); ?></div>
                    <div id="live-clock" class="clock-display">--:--:--</div>
                </div>

                <div class="w-100" style="max-width: 320px;">
                    <?php if ($state['show_checkin']): ?>
                        <a href="formAbsence.php?type=CheckIn" class="btn btn-action btn-check-in w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-geo-alt-fill"></i> Check In Now
                        </a>
                        <p class="text-muted small mt-3 mb-0">Start your day by checking in.</p>

                    <?php elseif ($state['show_checkout']): ?>
                        <a href="formAbsence.php?type=CheckOut" class="btn btn-action btn-check-out w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-box-arrow-right"></i> Check Out
                        </a>
                        <p class="text-muted small mt-3 mb-0">Don't forget to check out before leaving.</p>

                    <?php else: ?>
                        <div class="status-alert d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-check-circle-fill text-success"></i>
                            <span class="text-primary fw-bold"><?php echo $state['info_message'] ?: 'You are all set for today.'; ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-5 col-lg-6">
            <div class="minimal-card border p-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div>
                            <h5 class="text-primary fw-bold mb-1">Attendance Log</h5>
                            <p class="text-muted small">Review your past activity.</p>
                        </div>
                        <div class="history-icon-bg">
                            <i class="bi bi-calendar-range"></i>
                        </div>
                    </div>
                    <p class="text-muted small" style="line-height: 1.6;">
                        View your complete attendance history, including check-in times, check-out times, and total work hours for the month.
                    </p>
                </div>

                <div class="mt-4">
                    <a href="logAbsence.php" class="btn btn-outline-primary rounded-pill w-100 fw-semibold py-2">
                        View Full History <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php ob_start(); ?>

<script>
    var audio = new Audio("<?php echo ADMIN_URL; ?>assets/audio/success.mp3");

    $(document).ready(function() {
        // 4. Menampilkan notifikasi dari flash message
        const flashData = $('#flash-data');
        if (flashData.length) {
            const type = flashData.data('type');
            const message = flashData.data('message');

            let iconType = 'info';
            let titleText = 'Notification';

            if (type === 'success') {
                iconType = 'success';
                titleText = 'Success!';
            } else if (type === 'danger') {
                iconType = 'error';
                titleText = 'Gagal!';
            } else if (type === 'warning') {
                iconType = 'warning';
                titleText = 'Peringatan!';
            }

            // Buat objek audio
            const playPromise = audio.play();

            if (playPromise !== undefined) {
                playPromise.then(_ => {}).catch(error => {
                    console.warn(`Audio blocked by browser (Type: ${type}).`, error);
                });
            }
            Swal.fire({
                icon: iconType,
                title: titleText,
                text: message,
                showConfirmButton: false,
                timer: 2000
            });
        }
    });
    // Modern Clock Script
    function updateClock() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', {
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        document.getElementById('live-clock').innerText = timeString;
    }

    // Update immediately then every second
    updateClock();
    setInterval(updateClock, 1000);
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/member_footer.php';
?>