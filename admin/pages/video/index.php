<?php

/**
 * FILE: admin/pages/video/index.php
 * FUNCTION: Page to display video data
 */

require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Video Data';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Video Data</h3>
                <p class="text-subtitle text-muted">List of Lab video</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Video</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Video List</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/video/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Video
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-bordered" id="table-video" style="font-size: 0.8rem;">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Title</th>
                                <th>Description</th>
                                <th width="20%">Preview</th>
                                <th width="20%">Action</th>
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
    $(document).ready(function() {
        $("#table-video").DataTable({
            "processing": true,
            "serverSide": false,
            "autoWidth": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/video/getAll.php'; ?>",
            "columns": [{
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    },
                    className: "text-center",
                    width: "5%"
                },
                {
                    data: 'title',
                    width: "20%"
                },
                {
                    data: "description",
                    render: function(data) {
                        return data;
                    }
                },
                {
                    data: "preview",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    width: "25%"
                },
                {
                    data: null,
                    className: "text-center",
                    orderable: false,
                    width: "15%",
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="<?php echo ADMIN_URL; ?>pages/video/edit.php?id=${row.id}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>pages/video/delete.php?id=${row.id}" 
                                   class="btn btn-sm btn-danger" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this video?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        `;
                    }
                }
            ],
            "createdRow": function(row, data, dataIndex) {
                $('td', row).addClass('align-middle');
            }
        });
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>