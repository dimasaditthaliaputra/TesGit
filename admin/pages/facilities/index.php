<?php
/**
 * FILE: admin/pages/facilities/index.php
 * FUNCTION: Page to display list of facilities with DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/FacilitiesController.php';

$page_title = 'Facilities Data';
$use_datatables = true;
$controller = new FacilitiesController();

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Facilities Data</h3>
                <p class="text-subtitle text-muted">Manage Lab InLET facilities data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Facilities</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Facilities List</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/facilities/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Facility
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-facility">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%">Image</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Quantity</th>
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
        $("#table-facility").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/facilities/getAll.php'; ?>",
            "order": [[2, "asc"]], // Sort by name
            "columns": [
                {
                    data: "id_facility",
                    orderable: true,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "image_facility",
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if (data) {
                            return `<img src="${data}" alt="${row.facility_name}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">`;
                        } else {
                            return `<div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 4px;">
                                        <i class="fas fa-cog fa-2x"></i>
                                    </div>`;
                        }
                    }
                },
                {
                    data: "facility_name",
                    orderable: true,
                    searchable: true,
                    render: function(data) {
                        return `<strong>${data}</strong>`;
                    }
                },
                {
                    data: "description",
                    orderable: false,
                    searchable: true
                },
                {
                    data: "quantity",
                    orderable: true,
                    searchable: true
                },
                {
                    data: null,
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="<?php echo ADMIN_URL; ?>pages/facilities/edit.php?id=${row.id_facility}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>pages/facilities/delete.php?id=${row.id_facility}" 
                                   class="btn btn-sm btn-danger" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this facility?')">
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
                "zeroRecords": "No facilities data available",
                "emptyTable": "No facilities data available",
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