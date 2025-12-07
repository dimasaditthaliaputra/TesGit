<?php

/**
 * FILE: admin/pages/partner/index.php
 * FUNCTION: Display partner data
 */

require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Partner Data';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<style>
    #table-partner img {
        cursor: pointer;
        transition: transform 0.2s;
        border-radius: 5px;
    }

    #table-partner img:hover {
        transform: scale(1.05);
        opacity: 0.8;
    }
</style>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Partner Data</h3>
                <p class="text-subtitle text-muted">Display partner data</p>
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
        <div class="card border">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Partner List</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/partner/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Partner
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-partner">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Name</th>
                                <th width="15%" class="text-center">Logo</th>
                                <th class="text-center">URL</th>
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
</div>

<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imagePreviewLabel">Image Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="previewImageTarget" class="img-fluid rounded" style="max-height: 80vh;" alt="Preview">
            </div>
        </div>
    </div>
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
                    className: "text-center",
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
                    className: "text-center",
                },
                {
                    data: "url",
                    name: "url",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function(data) {
                        if (data) {
                            return `<a href="${data}" target="_blank" class="text-primary">
                                        <i class="bi bi-link-45deg"></i> Visit
                                    </a>`;
                        }
                        return '';
                    }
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

        $('#table-partner').on('click', 'img', function() {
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