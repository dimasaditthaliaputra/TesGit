<?php

/**
 * FILE: admin/pages/booking/index.php
 * FUNCTION: Page to display booking data
 */

require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Booking Data';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Booking Data</h3>
                <p class="text-subtitle text-muted">List of all room and equipment bookings</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Bookings</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Booking List</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-booking">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Name & Code</th>
                                <th>Institution</th>
                                <th>Booking List (Room + Equipments)</th>
                                <th width="10%" class="text-center">Status</th>
                                <th width="10%" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="bookingDetailModal" tabindex="-1" aria-labelledby="bookingDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookingDetailLabel">Booking Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="modal-content-details">Loading...</div>
            </div>
            <div class="modal-footer" id="modal-footer-action">
            </div>
        </div>
    </div>
</div>

<?php
ob_start();
?>

<script>
    function getStatusBadge(status) {
        let badgeClass = 'bg-secondary';
        switch (status) {
            case 'Pending':
                badgeClass = 'bg-warning text-dark';
                break;
            case 'Approved':
                badgeClass = 'bg-success';
                break;
            case 'Rejected':
                badgeClass = 'bg-danger';
                break;
            case 'Completed':
                badgeClass = 'bg-primary';
                break;
        }
        return `<span class="badge ${badgeClass}">${status}</span>`;
    }

    function formatEquipmentList(equipment_list) {
        if (!equipment_list) return 'No Equipments';
        const list = JSON.parse(equipment_list);
        if (list.length === 0) return 'No Equipments';
        return '<ul>' + list.map(item => `<li>${item}</li>`).join('') + '</ul>';
    }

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

        const table = $("#table-booking").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/booking/getAll.php'; ?>",
            "columns": [{
                    data: null,
                    name: "order",
                    orderable: true,
                    searchable: false,
                    className: "text-center",
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "name",
                    name: "name",
                    orderable: true,
                    searchable: true,
                    render: function(data, type, row) {
                        return `<strong>${data}</strong><br><span class="badge bg-info">${row.booking_code}</span>`;
                    }
                },
                {
                    data: "institution",
                    name: "institution",
                    orderable: false,
                    searchable: true
                },
                {
                    data: "room_name",
                    name: "room_name",
                    orderable: false,
                    searchable: true,
                    render: function(data, type, row) {
                        let content = `<strong>Room:</strong> ${data}<br>`;
                        content += `<strong>Equipments:</strong> ${formatEquipmentList(row.equipment_list)}`;
                        return content;
                    }
                },
                {
                    data: "status",
                    name: "status",
                    orderable: true,
                    searchable: true,
                    className: "text-center",
                    render: function(data, type, row) {
                        return getStatusBadge(data);
                    }
                },
                {
                    data: "booking_code",
                    name: "action",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function(data, type, row) {
                        return `
                            <button type="button" 
                                   class="btn btn-sm btn-primary btn-detail" 
                                   data-booking-code="${data}" 
                                   title="Details">
                                <i class="bi bi-info-circle me-1"></i> Details
                            </button>
                        `;
                    }
                }
            ],
            // ... (language options omitted for brevity)
        });

        // Handle Details Button Click
        $('#table-booking').on('click', '.btn-detail', function() {
            const bookingCode = $(this).data('booking-code');
            const modalBody = $('#modal-content-details');
            const modalFooter = $('#modal-footer-action');
            modalBody.html('Loading details...');
            modalFooter.html('<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>');

            $.ajax({
                url: '<?php echo ADMIN_URL; ?>pages/booking/getDetails.php', // A new file to get details
                type: 'GET',
                data: {
                    code: bookingCode
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success && response.data) {
                        const data = response.data;
                        const equipmentListHtml = data.equipment_list ? formatEquipmentList(data.equipment_list) : '<ul><li>No Equipments</li></ul>';
                        const documentLink = data.document_file ?
                            `<a href="<?php echo UPLOAD_URL . 'documents_booking/'; ?>${data.document_file}" download="${data.booking_code}_document.pdf" target="_blank" class="btn btn-sm btn-outline-primary mt-2"><i class="bi bi-file-earmark-text"></i> Download Document</a>` :
                            '<p class="text-muted">No document uploaded.</p>';

                        let detailsHtml = `
                            <table class="table table-bordered table-sm">
                                <tr><th>Booking Code</th><td><span class="badge bg-info">${data.booking_code}</span></td></tr>
                                <tr><th>Status</th><td>${getStatusBadge(data.status)}</td></tr>
                                <tr><th>Name</th><td>${data.name} (${data.phone_number})</td></tr>
                                <tr><th>Institution</th><td>${data.institution}</td></tr>
                                <tr><th>Activity</th><td>${data.activity_name}</td></tr>
                                <tr><th>Room</th><td>${data.room_name}</td></tr>
                                <tr><th>Start</th><td>${data.date_start} at ${data.time_start}</td></tr>
                                <tr><th>End</th><td>${data.date_end} at ${data.time_end}</td></tr>
                                <tr><th>Document</th><td>${documentLink}</td></tr>
                                <tr><th>Equipments</th><td>${equipmentListHtml}</td></tr>
                            </table>
                        `;
                        modalBody.html(detailsHtml);

                        // Action buttons logic
                        let actionButtons = `<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>`;

                        // Check if the current time is after the booking end time
                        const endDateTime = new Date(`${data.date_end}T${data.time_end}`);
                        const now = new Date();
                        const isExpired = now > endDateTime;

                        if (data.status === 'Pending') {
                            actionButtons += `
                                <button type="button" class="btn btn-success btn-status-update" data-id="${data.booking_id}" data-status="Approved">Approve</button>
                                <button type="button" class="btn btn-danger btn-status-update" data-id="${data.booking_id}" data-status="Rejected">Reject</button>
                            `;
                        } else if (data.status === 'Approved' && isExpired) {
                            actionButtons += `
                                <button type="button" class="btn btn-primary btn-status-update" data-id="${data.booking_id}" data-status="Completed">Mark as Completed</button>
                            `;
                        }

                        modalFooter.html(actionButtons);

                    } else {
                        modalBody.html('<div class="alert alert-danger">Failed to load booking details.</div>');
                    }
                },
                error: function() {
                    modalBody.html('<div class="alert alert-danger">An error occurred while fetching data.</div>');
                }
            });

            const myModal = new bootstrap.Modal(document.getElementById('bookingDetailModal'));
            myModal.show();
        });

        // Handle Status Update Button Click
        $('#modal-footer-action').on('click', '.btn-status-update', function() {
            const id = $(this).data('id');
            const newStatus = $(this).data('status');

            if (confirm(`Are you sure you want to change the status to ${newStatus}?`)) {
                // Send AJAX request to update status
                $.ajax({
                    url: '<?php echo ADMIN_URL; ?>pages/booking/updateStatus.php', // A new file to update status
                    type: 'POST',
                    data: {
                        id: id,
                        status: newStatus
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            $('#bookingDetailModal').modal('hide');
                            table.ajax.reload(); // Reload DataTable
                        } else {
                            alert('Update failed: ' + response.message);
                        }
                    },
                    error: function() {
                        alert('An error occurred during the status update.');
                    }
                });
            }
        });
    });
</script>

<?php
$additional_js = ob_get_clean();

include __DIR__ . '/../../../includes/admin_footer.php';
?>