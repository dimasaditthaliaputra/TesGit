<?php
/**
 * FILE: admin/pages/news/index.php
 * FUNCTION: Page to display list of news with DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/NewsController.php';

$page_title = 'News Data';
$use_datatables = true; // Flag untuk load DataTables

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>News Data</h3>
                <p class="text-subtitle text-muted">Manage Lab InLET news and announcements</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">News</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">News List</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/news/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add News
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped" id="table-news">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%">Image</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>Publish Date</th>
                                <th>Status</th>
                                <th>Author</th>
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
        $("#table-news").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/news/getAll.php'; ?>",
            "order": [[4, "desc"]], // Sort by publish date descending
            "columns": [
                {
                    data: null,
                    name: "order",
                    orderable: true,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "image_name",
                    name: "image_name",
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if (data) {
                            return `<img src="${data}" alt="Thumb" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">`;
                        } else {
                            return `<div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; border-radius: 4px;">
                                        <i class="fas fa-image fa-2x"></i>
                                    </div>`;
                        }
                    }
                },
                {
                    data: "title",
                    name: "title",
                    orderable: false,
                    searchable: true,
                    render: function(data, type, row) {
                        return `<strong>${data}</strong>`;
                    }
                },
                {
                    data: "content",
                    name: "content",
                    orderable: false,
                    searchable: true
                },
                {
                    data: "publish_date",
                    name: "publish_date",
                    orderable: false,
                    searchable: false
                },
                {
                    data: "is_publish",
                    name: "is_publish",
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if (data == 1) {
                            return '<span class="badge bg-success">Published</span>';
                        } else {
                            return '<span class="badge bg-warning text-dark">Draft</span>';
                        }
                    }
                },
                {
                    data: "created_by_name",
                    name: "created_by_name",
                    orderable: false,
                    searchable: true,
                    render: function(data, type, row) {
                        return `<span class="badge bg-info"><i class="fas fa-user"></i> ${data}</span>`;
                    }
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
                                <a href="<?php echo ADMIN_URL; ?>pages/news/edit.php?id=${row.id}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>pages/news/delete.php?id=${row.id}" 
                                   class="btn btn-sm btn-danger" 
                                   title="Delete"
                                   onclick="return confirm('Are you sure you want to delete this news?')">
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
                "zeroRecords": "No news data available",
                "emptyTable": "No news data available",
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