<?php

/**
 * FILE: admin/pages/partner/index.php
 * FUNGSI: Halaman untuk menampilkan daftar partner
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/PartnerController.php';

$page_title = 'Data Partner';
$use_datatables = true;
$controller = new PartnerController();

// Handle pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;

$result = $controller->getPaginated($page, $limit);
$partners = $result['data'];
$pagination = $result['pagination'];
$total = $result['total'];

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Partner</h3>
                <p class="text-subtitle text-muted">Kelola data partner Lab InLET</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Partner</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Daftar Partner</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/partner/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Partner
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-partner">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama</th>
                                <th width="10%">Logo</th>
                                <th>URL</th>
                                <th width="15%" class="text-center">Aksi</th>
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
        $("#table-partner").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/partner/getAll.php'; ?>",
            "columns": [{
                    data: "null",
                    name: "order",
                    orderable: true,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "partner_name",
                    name: "partner_name",
                    orderable: true,
                    searchable: true
                },
                {
                    data: "partner_logo",
                    name: "partner_logo",
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return `<img src="${data}" alt="${row.partner_name}" style="width: 50px;">`;
                    }
                },
                {
                    data: "url",
                    name: "url",
                    orderable: false,
                    searchable: false,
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
                                <a href="<?php echo ADMIN_URL; ?>pages/partner/edit.php?id=${row.id}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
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