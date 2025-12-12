<?php

/**
 * FILE: member/pages/absence/logAbsence.php
 */
require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Attendance History';
$use_datatables = true;

include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3>Attendance History</h3>
</div>

<section class="section">
    <div class="card border">
        <div class="card-body">
            <table class="table table-striped table-bordered" id="table-log">
                <thead>
                    <tr>
                        <th class="text-left">Date</th>
                        <th class="text-center">Check In</th>
                        <th class="text-center">Check In Time</th>
                        <th class="text-center">Check Out</th>
                        <th class="text-center">Check Out Time</th>
                        <th class="text-center">Maps</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="imgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="" id="modalImage" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    $(document).ready(function() {
        var table = $('#table-log').DataTable({
            "processing": true,
            "responsive": true, 
            "autoWidth": false,
            "pageLength": 10,
            "ajax": {
                "url": "getAll.php",
                "type": "GET"
            },
            "columns": [{
                    data: "attendance_date",
                    className: "text-center",
                    render: function(data) {
                        return new Date(data).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        });
                    }
                },
                {
                    data: "check_in_status",
                    className: "text-center",
                    render: function(data, type, row) {
                        if (!data) return '-';
                        let color = (data === 'ON_TIME') ? 'success' : 'warning';

                        let img = '';
                        if (row.check_in_photo) {
                            img = `<br><img src="<?php echo UPLOAD_URL . 'absence/'; ?>${row.check_in_photo}" 
                                   class="img-thumbnail mt-1 zoom-img" style="width:50px; cursor:pointer;">`;
                        }
                        return `<span class="badge bg-${color}">${data}</span>${img}`;
                    }
                },
                {
                    data: "check_in_time",
                    className: "text-center"
                },
                {
                    data: "check_out_status",
                    className: "text-center",
                    render: function(data, type, row) {
                        if (!data) return '-';
                        let color = (data === 'ON_TIME') ? 'success' : 'danger';

                        let img = '';
                        if (row.check_out_photo) {
                            img = `<br><img src="<?php echo UPLOAD_URL . 'absence/'; ?>${row.check_out_photo}" 
                                   class="img-thumbnail mt-1 zoom-img" style="width:50px; cursor:pointer;">`;
                        }
                        return `<span class="badge bg-${color}">${data}</span>${img}`;
                    }
                },
                {
                    data: "check_out_time",
                    className: "text-center"
                },
                {
                    data: null,
                    className: "text-center",
                    render: function(data, type, row) {
                        // Create a link to Google Maps if coords exist
                        if (row.check_in_lat) {
                            return `<a href="https://www.google.com/maps?q=${row.check_in_lat},${row.check_in_long}" target="_blank" class="btn btn-sm btn-info"><i class="bi bi-geo-alt"></i></a>`;
                        }
                        return '-';
                    }
                }
            ]
        });

        // Handle Image Click
        $('#table-log').on('click', '.zoom-img', function() {
            $('#modalImage').attr('src', $(this).attr('src'));
            new bootstrap.Modal(document.getElementById('imgModal')).show();
        });
    });
</script>
<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/member_footer.php';
?>