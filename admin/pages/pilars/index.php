<?php

/**
 * FILE: admin/pages/pilars/index.php
 * FUNCTION: Page to display list of pillars with DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Pillars Data';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<style>
    #table-pillars img {
        cursor: pointer;
        transition: transform 0.2s;
        border-radius: 5px;
    }
    #table-pillars img:hover {
        transform: scale(1.05);
        opacity: 0.8;
    }
</style>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Pillars Data</h3>
                <p class="text-subtitle text-muted">Manage Lab pillars data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pillars</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Pillars List</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/pilars/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Pillars
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-pillars">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="10%" class="text-center">Image</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th width="15%" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagePreviewLabel">Image Preview</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center bg-light">
                    <img src="" id="previewImageTarget" class="img-fluid rounded" style="max-height: 80vh;" alt="Preview">
                </div>
            </div>
        </div>
    </div>
</div>

<?php
ob_start();
?>

<script>
    $(document).ready(function() {
        $("#table-pillars").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/pilars/getAll.php'; ?>",
            "columns": [{
                    data: null,
                    name: "order",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "icon_image",
                    name: "icon_image",
                    orderable: false,
                    searchable: false,
                    className: "text-center"
                },
                {
                    data: "title",
                    name: "title",
                    orderable: true,
                    searchable: true,
                    render: function(data, type, row) {
                        return `<strong>${data}</strong>`;
                    }
                },
                {
                    data: "description",
                    name: "description",
                    orderable: false,
                    searchable: true
                },
                {
                    data: null,
                    name: "action",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="<?php echo ADMIN_URL; ?>pages/pilars/edit.php?id=${row.id}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>pages/pilars/delete.php?id=${row.id}" 
                                   class="btn btn-sm btn-danger" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this pillar?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        `;
                    }
                }
            ],
            "language": {
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "Showing 0 to 0 of 0 entries",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No pillars data available",
                "emptyTable": "No pillars data available",
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": "Next",
                    "previous": "Previous"
                }
            }
        });

        $('#table-pillars').on('click', 'img', function() {
            var src = $(this).attr('src');
            var alt = $(this).attr('alt') || 'Image Preview';

            $('#previewImageTarget').attr('src', src);
            $('#imagePreviewLabel').text(alt);

            var myModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            myModal.show();
        });
    });
</script>

<?php
$additional_js = ob_get_clean();

include __DIR__ . '/../../../includes/admin_footer.php';
?>