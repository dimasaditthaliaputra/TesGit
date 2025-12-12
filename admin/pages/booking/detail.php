<?php
/**
 * FILE: admin/pages/booking/detail.php
 * FUNCTION: Full page view for booking details
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/BookingController.php';

$booking_code = isset($_GET['code']) ? sanitize($_GET['code']) : '';

// Redirect if no code
if (empty($booking_code)) {
    header("Location: index.php");
    exit;
}

$controller = new BookingController();
$data = $controller->getDetailsByCode($booking_code);

// Handle Not Found
if (!$data) {
    include __DIR__ . '/../../../includes/admin_header.php';
    echo '<div class="page-heading"><div class="alert alert-danger">Booking not found. <a href="index.php">Go Back</a></div></div>';
    include __DIR__ . '/../../../includes/admin_footer.php';
    exit;
}

$page_title = 'Booking Details - ' . $data['booking_code'];
include __DIR__ . '/../../../includes/admin_header.php';

// Prepare data for view
$equipment_list = json_decode($data['equipment_list'] ?? '[]', true);
$doc_url = !empty($data['document_file']) ? UPLOAD_URL . 'documents_booking/' . $data['document_file'] : null;

// Determine if action buttons are needed
$endDateTime = new DateTime($data['date_end'] . ' ' . $data['time_end']);
$now = new DateTime();
$isExpired = $now > $endDateTime;
?>

<style>
    /* Minimalist Styles */
    .detail-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }
    .detail-value {
        font-size: 0.95rem;
        font-weight: 500;
        color: #212529;
        margin-bottom: 1rem;
    }
    .iframe-container {
        width: 100%;
        height: 75vh;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
</style>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3 class="mb-1">Booking Details</h3>
            <p class="text-muted m-0">
                Code: <span class="font-monospace text-primary">#<?php echo $data['booking_code']; ?></span>
            </p>
        </div>
        <a href="index.php" class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<section class="section">
    <div class="row g-4">
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4 border-bottom pb-2">Information</h5>

                    <div class="mb-3">
                        <div class="detail-label">Status</div>
                        <div id="status-display">
                            <?php 
                                $badgeClass = 'bg-secondary';
                                if ($data['status'] === 'Pending') $badgeClass = 'bg-warning text-dark';
                                elseif ($data['status'] === 'Approved') $badgeClass = 'bg-success';
                                elseif ($data['status'] === 'Rejected') $badgeClass = 'bg-danger';
                                elseif ($data['status'] === 'Completed') $badgeClass = 'bg-primary';
                            ?>
                            <span class="badge <?php echo $badgeClass; ?> fs-6 px-3 py-2 rounded-pill"><?php echo $data['status']; ?></span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="detail-label">Applicant</div>
                            <div class="detail-value"><?php echo htmlspecialchars($data['name']); ?></div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">Institution</div>
                            <div class="detail-value"><?php echo htmlspecialchars($data['institution']); ?></div>
                        </div>
                    </div>

                    <div class="detail-label">Activity</div>
                    <div class="detail-value"><?php echo htmlspecialchars($data['activity_name']); ?></div>

                    <div class="detail-label">Contact</div>
                    <div class="detail-value"><i class="bi bi-whatsapp text-success me-1"></i> <?php echo htmlspecialchars($data['phone_number']); ?></div>

                    <hr class="my-4 text-muted opacity-25">

                    <h5 class="card-title mb-3">Usage Details</h5>
                    
                    <div class="detail-label">Room</div>
                    <div class="detail-value text-primary fw-bold"><?php echo htmlspecialchars($data['room_name']); ?></div>

                    <div class="row">
                        <div class="col-6">
                            <div class="detail-label">Start Time</div>
                            <div class="detail-value"><?php echo date('d M Y, H:i', strtotime($data['date_start'] . ' ' . $data['time_start'])); ?></div>
                        </div>
                        <div class="col-6">
                            <div class="detail-label">End Time</div>
                            <div class="detail-value"><?php echo date('d M Y, H:i', strtotime($data['date_end'] . ' ' . $data['time_end'])); ?></div>
                        </div>
                    </div>

                    <div class="detail-label">Requested Equipments</div>
                    <div class="detail-value">
                        <?php if(empty($equipment_list)): ?>
                            <span class="text-muted fst-italic">None</span>
                        <?php else: ?>
                            <ul class="mb-0 ps-3">
                                <?php foreach($equipment_list as $item): ?>
                                    <li><?php echo htmlspecialchars($item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>

                    <div class="mt-5 pt-3 border-top" id="action-area">
                        <div class="d-grid gap-2">
                            <?php if ($data['status'] === 'Pending'): ?>
                                <button type="button" class="btn btn-success btn-status-update" data-id="<?php echo $data['booking_id']; ?>" data-status="Approved">
                                    <i class="bi bi-check-circle me-1"></i> Approve Request
                                </button>
                                <button type="button" class="btn btn-danger btn-status-update" data-id="<?php echo $data['booking_id']; ?>" data-status="Rejected">
                                    <i class="bi bi-x-circle me-1"></i> Reject Request
                                </button>
                            <?php elseif ($data['status'] === 'Approved' && $isExpired): ?>
                                <button type="button" class="btn btn-primary btn-status-update" data-id="<?php echo $data['booking_id']; ?>" data-status="Completed">
                                    <i class="bi bi-check-all me-1"></i> Mark as Completed
                                </button>
                            <?php else: ?>
                                <button class="btn btn-light text-muted" disabled>No actions available</button>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0">Document Preview</h5>
                    <?php if ($doc_url): ?>
                        <a href="<?php echo $doc_url; ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Open in New Tab
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <div class="iframe-container">
                        <?php if ($doc_url): ?>
                            <iframe src="<?php echo $doc_url; ?>#toolbar=0" title="Document Preview"></iframe>
                        <?php else: ?>
                            <div class="text-center text-muted">
                                <i class="bi bi-file-earmark-x display-4"></i>
                                <p class="mt-2">No document uploaded for this booking.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
ob_start();
?>
<script>
$(document).ready(function() {
    $('.btn-status-update').on('click', function() {
        const id = $(this).data('id');
        const newStatus = $(this).data('status');
        const btn = $(this);

        Swal.fire({
            title: 'Update Status?',
            text: `Change booking status to ${newStatus}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: newStatus === 'Rejected' ? '#dc3545' : '#198754',
            confirmButtonText: `Yes, ${newStatus} it!`
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');

                $.ajax({
                    url: '<?php echo ADMIN_URL; ?>pages/booking/updateStatus.php',
                    type: 'POST',
                    data: { id: id, status: newStatus },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Updated!', response.message, 'success').then(() => {
                                location.reload(); // Reload to update UI state
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                            btn.prop('disabled', false).text('Try Again');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Server connection failed.', 'error');
                        btn.prop('disabled', false).text('Try Again');
                    }
                });
            }
        });
    });
});
</script>
<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>