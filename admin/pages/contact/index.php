<?php

/**
 * FILE: admin/pages/contact/index.php
 * FUNGSI: Halaman untuk menampilkan daftar pesan kontak
 */

require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Guest Book';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Guess Book</h3>
                <p class="text-subtitle text-muted">Manage messages sent by users</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Guess Book</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Guess Book List</h5>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-contact">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Name</th>
                                <th width="15%">Email</th>
                                <th width="20%">Institution</th>
                                <th width="30%">Message</th>
                                <th width="10%">Phone Number</th>
                                <th width="15%">Date</th>
                                <th width="15%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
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
    $(document).ready(function() {
        $("#table-contact").DataTable({
            "processing": true,
            "serverSide": false,
            "autoWidth": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/contact/getAll.php'; ?>",
            "columns": [{
                    data: "null",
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
                    render: function(data) {
                        return '<strong>' + data + '</strong>';
                    }
                },
                {
                    data: "email",
                    name: "email",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "institution",
                    name: "institution",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "message",
                    name: "message",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "phone_number",
                    name: "phone_number",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "submit_date",
                    name: "submit_date",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "null",
                    name: "action",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="<?php echo ADMIN_URL; ?>pages/partner/delete.php?id=${row.id}" 
                                   class="btn btn-sm btn-danger" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this partner?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        `;
                    }
                },
            ]
        });
    });
</script>

<?php
$additional_js = ob_get_clean();

include __DIR__ . '/../../../includes/admin_footer.php';
?>