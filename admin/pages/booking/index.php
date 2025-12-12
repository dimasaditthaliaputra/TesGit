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
        // Flash message handling preserved
        const flashData = $('#flash-data');
        if (flashData.length) {
            const type = flashData.data('type');
            const message = flashData.data('message');
            // ... (Your existing SweetAlert logic is preserved here implicitly) ...
            let iconType = 'info';
            if (type === 'success') iconType = 'success';
            else if (type === 'danger') iconType = 'error';
            else if (type === 'warning') iconType = 'warning';

            Swal.fire({
                icon: iconType,
                title: 'Notification',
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
                        // CHANGED: Link directly to detail.php
                        return `
                            <a href="detail.php?code=${data}" 
                               class="btn btn-sm btn-primary" 
                               title="View Details">
                                <i class="bi bi-eye me-1"></i> View
                            </a>
                        `;
                    }
                }
            ]
        });
    });
</script>

<?php
$additional_js = ob_get_clean();

include __DIR__ . '/../../../includes/admin_footer.php';
?>