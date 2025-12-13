<?php

/**
 * FILE: member/pages/absence/logAbsence.php
 */
require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Attendance History';
$use_datatables = true;

// Custom CSS untuk tampilan modern dan interaktif
ob_start();
?>
<style>
    /* Custom CSS untuk Tampilan Card-Like pada DataTables */
    #table-log.dataTable {
        border-collapse: collapse !important;
        width: 100% !important;
    }

    #table-log.dataTable thead {
        display: none;
    }

    #table-log.dataTable tbody tr {
        display: block;
        margin-bottom: 1rem;
        padding: 0.5rem;
        border-radius: 0.75rem;
        background-color: #ffffff;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    #table-log.dataTable tbody tr:hover {
        transform: translateY(-3px) scale(1.005);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        background-color: #f8f9fa;
        cursor: pointer;
    }

    #table-log.dataTable tbody td {
        display: block;
        padding: 0.25rem 0.5rem;
        border: none !important;
        line-height: 1.4;
    }

    .card-label {
        font-weight: 600;
        color: #6c757d;
        font-size: 0.8rem;
        display: block;
        margin-bottom: 0;
    }

    .badge-status {
        padding: 0.4em 0.7em;
        font-size: 0.85rem;
        font-weight: 700;
        border-radius: 0.5rem;
        min-width: 70px;
    }

    .zoom-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 0.5rem;
        transition: transform 0.3s ease;
    }

    .zoom-img:hover {
        transform: scale(1.05);
    }

    .btn-map-styled {
        background-color: #3b5998;
        border-color: #3b5998;
        color: white;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: background-color 0.2s;
        width: 40px;
        height: 40px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .btn-map-styled:hover {
        background-color: #4c70ba;
        color: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    @media (min-width: 768px) {
        #table-log.dataTable thead {
            display: table-header-group;
        }

        #table-log.dataTable tbody tr {
            display: table-row;
            margin-bottom: 0;
            box-shadow: none;
            border-radius: 0;
            border-bottom: 1px solid #dee2e6;
            background-color: transparent;
        }

        #table-log.dataTable tbody tr:hover {
            transform: none;
            box-shadow: none;
            background-color: #e9ecef;
        }

        #table-log.dataTable tbody td {
            display: table-cell;
            padding: 0.75rem;
            vertical-align: middle;
            text-align: center;
        }

        .card-label {
            display: none;
        }

        .table-responsive-scroll {
            overflow-x: auto;
        }
    }

    #imgModal .modal-content {
        border-radius: 1rem;
        border: none;
        background: transparent;
    }

    #imgModal .modal-body {
        padding: 0;
    }

    #modalImage {
        max-height: 90vh;
    }
</style>
<?php
$additional_css = ob_get_clean();

include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3>Attendance History</h3>
</div>

<section class="section">
    <div class="card card-modern">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table" id="table-log" style="min-width: 800px;">
                    <thead>
                        <tr>
                            <th class="text-left">Date</th>
                            <th class="text-center">Check In Status</th>
                            <th class="text-center">Check In Time</th>
                            <th class="text-center">Check Out Status</th>
                            <th class="text-center">Check Out Time</th>
                            <th class="text-center">Map</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="imgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="modalImage" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    // Fungsi untuk mengkonversi status ke format yang mudah dibaca
    function parseStatus(status) {
        if (!status) return '';
        // Mengganti underscore dengan spasi dan membuat huruf pertama setiap kata menjadi kapital
        return status.toLowerCase().split('_').map(word => 
            word.charAt(0).toUpperCase() + word.slice(1)
        ).join(' ');
    }

    $(document).ready(function() {
        var table = $('#table-log').DataTable({
            "processing": true,
            "responsive": false, // Nonaktifkan DataTables Responsive, ganti dengan .table-responsive
            "autoWidth": false,
            "pageLength": 10,
            "order": [
                [0, "desc"]
            ],
            "ajax": "<?php echo MEMBER_URL . 'pages/absence/getAll.php'; ?>",
            "columns": [{
                    data: "attendance_date",
                    className: "text-center align-middle",
                    render: function(data, type, row) {
                        if (type === 'sort' || type === 'type') return data;
                        // Tampilkan tanggal dengan ikon
                        return `<i class="bi bi-calendar-check me-2"></i> ${new Date(data).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        })}`;
                    }
                },
                {
                    data: "check_in_status",
                    className: "text-center align-middle",
                    render: function(data, type, row) {
                        // MODIFIKASI: Menggunakan parseStatus() untuk menampilkan teks
                        if (!data) return ''; 
                        
                        let displayStatus = parseStatus(data); // Konversi status
                        
                        // Mapping status ke warna badge
                        let color = (data === 'ON_TIME') ? 'success' : 'warning';
                        let icon = (data === 'ON_TIME') ? 'bi-check-circle' : 'bi-exclamation-triangle';

                        let img = '';
                        if (row.check_in_photo) {
                            // Thumbnail kecil, clickable, menggunakan Bootstrap icon
                            img = `<br><a href="#" data-img-url="<?php echo UPLOAD_URL . 'absence/'; ?>${row.check_in_photo}" 
                                            class="zoom-btn d-inline-block mt-2" title="Zoom In">
                                            <img src="<?php echo UPLOAD_URL . 'absence/'; ?>${row.check_in_photo}" 
                                                class="img-fluid zoom-img">
                                        </a>`;
                        }
                        // Menggunakan displayStatus
                        return `<span class="badge bg-${color}"><i class="bi ${icon} me-1"></i> ${displayStatus}</span>${img}`;
                    }
                },
                {
                    data: "check_in_time",
                    className: "text-center align-middle",
                    render: function(data, type, row) {
                        return data ? `<i class="bi bi-clock me-1"></i> ${data}` : '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: "check_out_status",
                    className: "text-center align-middle",
                    render: function(data, type, row) {
                        // MODIFIKASI: Menggunakan parseStatus() untuk menampilkan teks
                        if (!data) return '';

                        let displayStatus = parseStatus(data); // Konversi status

                        // Mapping status ke warna badge
                        let color = (data === 'ON_TIME') ? 'success' : 'danger';
                        let icon = (data === 'ON_TIME') ? 'bi-check-circle' : 'bi-x-circle';

                        let img = '';
                        if (row.check_out_photo) {
                            // Thumbnail kecil, clickable, menggunakan Bootstrap icon
                            img = `<br><a href="#" data-img-url="<?php echo UPLOAD_URL . 'absence/'; ?>${row.check_out_photo}" 
                                            class="zoom-btn d-inline-block mt-2" title="Zoom In">
                                            <img src="<?php echo UPLOAD_URL . 'absence/'; ?>${row.check_out_photo}" 
                                                class="img-fluid zoom-img">
                                        </a>`;
                        }
                        // Menggunakan displayStatus
                        return `<span class="badge bg-${color}"><i class="bi ${icon} me-1"></i> ${displayStatus}</span>${img}`;
                    }
                },
                {
                    data: "check_out_time",
                    className: "text-center align-middle",
                    render: function(data, type, row) {
                        return data ? `<i class="bi bi-clock me-1"></i> ${data}` : '<span class="text-muted">-</span>';
                    }
                },
                {
                    data: null,
                    className: "text-center align-middle",
                    render: function(data, type, row) {
                        // Create a link to Google Maps if coords exist
                        if (row.check_in_lat && row.check_in_long) {
                            // Gunakan tombol dengan ikon bootstrap
                            return `<a href="http://maps.google.com/maps?q=$${row.check_in_lat},${row.check_in_long}" 
                                            target="_blank" class="btn btn-sm btn-outline-info rounded-pill" title="Lihat Lokasi">
                                            <i class="bi bi-geo-alt-fill me-1"></i> Map
                                        </a>`;
                        }
                        return '<span class="text-muted">-</span>';
                    }
                }
            ],
            "createdRow": function(row, data, dataIndex) {
                // Requirement 9: Highlight baris jika check-in atau check-out terlambat/missing

                // Cek Check-In Status
                if (data.check_in_status === 'LATE' || !data.check_in_status) {
                    $(row).addClass('table-warning-highlight');
                }

                // Cek Check-Out Status (jika MISSING, gunakan highlight yang lebih menonjol)
                if (!data.check_out_status) {
                    $(row).removeClass('table-warning-highlight'); // Hapus jika sudah ada warning
                    $(row).addClass('table-danger-highlight');
                } else if (data.check_out_status === 'LATE') {
                    // Jika terlambat check-out, tapi check-in sudah LATE, biarkan warning.
                    // Jika check-in ON_TIME dan check-out LATE, gunakan warning highlight
                    if (data.check_in_status === 'ON_TIME') {
                        $(row).addClass('table-warning-highlight');
                    }
                }
            }
        });

        // Handle Image Click (menggunakan selector baru .zoom-btn)
        $('#table-log').on('click', '.zoom-btn', function(e) {
            e.preventDefault(); // Mencegah link pindah halaman
            const imgUrl = $(this).data('img-url');
            $('#modalImage').attr('src', imgUrl);
            // Inisialisasi dan tampilkan modal Bootstrap 5
            var imgModal = new bootstrap.Modal(document.getElementById('imgModal'));
            imgModal.show();
        });
    });
</script>
<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/member_footer.php';
?>