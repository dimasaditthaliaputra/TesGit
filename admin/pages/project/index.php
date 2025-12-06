<?php

/**
 * FILE: admin/pages/project/index.php
 * FUNCTION: Page to display list of projects with DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Project Data';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Project Data</h3>
                <p class="text-subtitle text-muted">Manage Lab project</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Project</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Project List</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/project/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Project
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-project">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Project Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Short Description</th>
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

<?php
ob_start();
?>

<script>
    $(document).ready(function() {
        $("#table-project").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/project/getAll.php'; ?>",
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
                    data: "project_title",
                    orderable: true,
                    searchable: true,
                    render: function(data) {
                        return `<strong>${data}</strong>`;
                    }
                },
                {
                    data: "category",
                    orderable: false,
                    searchable: true
                },
                {
                    data: "is_present",
                    orderable: true,
                    searchable: false,
                    className: "text-center",
                    render: function(data) {
                        if (data == 1) {
                            return '<span class="badge bg-success">In Progress</span>';
                        } else {
                            return '<span class="badge bg-secondary">Finished</span>';
                        }
                    }
                },
                {
                    data: "short_description",
                    orderable: false,
                    searchable: false
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="<?php echo ADMIN_URL; ?>pages/project/edit.php?id=${row.id}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>pages/project/delete.php?id=${row.id}" 
                                   class="btn btn-sm btn-danger" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this project?')">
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
                "zeroRecords": "No project data available",
                "emptyTable": "No project data available",
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": "Next",
                    "previous": "Previous"
                }
            }
        });
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>