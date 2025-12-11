<?php

/**
 * FILE: admin/pages/news/index.php
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/NewsController.php';
require_once __DIR__ . '/../../../helpers/functions.php';

$page_title = 'News Data';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    #table-news img {
        cursor: pointer;
        transition: transform 0.2s;
        border-radius: 5px;
    }

    #table-news img:hover {
        transform: scale(1.05);
        opacity: 0.8;
    }
</style>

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
        <div class="card border">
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
                    <table class="table table-striped table-bordered" id="table-news">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="10%" class="text-center">Image</th>
                                <th>Title</th>
                                <th>Content</th>
                                <th>Publish Date</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Author</th>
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

<!-- 3. Get type dan message dari controller -->
<?php if ($flash): ?>
    <div id="flash-data"
        data-type="<?php echo $flash['type']; ?>"
        data-message="<?php echo $flash['message']; ?>">
    </div>
<?php endif; ?>

<?php
ob_start();
?>

<script>
    var audio = new Audio("<?php echo ADMIN_URL; ?>assets/audio/success.mp3");

    $(document).ready(function() {
        // 4. Menampilkan notifikasi dari flash message
        const flashData = $('#flash-data');
        if (flashData.length) {
            const type = flashData.data('type');
            const message = flashData.data('message');

            let iconType = 'info';
            let titleText = 'Notification';

            if (type === 'success') {
                iconType = 'success';
                titleText = 'Berhasil!';
            } else if (type === 'danger') {
                iconType = 'error';
                titleText = 'Gagal!';
            } else if (type === 'warning') {
                iconType = 'warning';
                titleText = 'Peringatan!';
            }

            // Buat objek audio
            const playPromise = audio.play();

            if (playPromise !== undefined) {
                playPromise.then(_ => {}).catch(error => {
                    console.warn(`Audio blocked by browser (Type: ${type}).`, error);
                });
            }
            Swal.fire({
                icon: iconType,
                title: titleText,
                text: message,
                showConfirmButton: false,
                timer: 2000
            });
        }

        $("#table-news").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/news/getAll.php'; ?>",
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
                    data: "image_name",
                    name: "image_name",
                    orderable: false,
                    searchable: false,
                    className: "text-center"
                },
                {
                    data: "title",
                    name: "title",
                    orderable: false,
                    searchable: true,
                    render: function(data) {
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
                    className: "text-center",
                    render: function(data) {
                        return (data == 1) ? '<span class="badge bg-success">Published</span>' : '<span class="badge bg-warning text-dark">Draft</span>';
                    }
                },
                {
                    data: "created_by_name",
                    name: "created_by_name",
                    orderable: false,
                    searchable: true,
                    className: "text-center",
                    render: function(data) {
                        return `<span class="badge bg-info"><i class="fas fa-user"></i> ${data}</span>`;
                    }
                },
                {
                    data: null,
                    name: "action",
                    orderable: false,
                    searchable: false,
                    className: "text-center",
                    // 1.Ubah ke btn-delete
                    render: function(data, type, row) {
                        return `
                            <div class="btn-group" role="group">
                                <a href="<?php echo ADMIN_URL; ?>pages/news/edit.php?id=${row.id}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>pages/news/delete.php?id=${row.id}" 
                                   class="btn btn-sm btn-danger btn-delete" 
                                   title="Delete">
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

        $('#table-news').on('click', 'img', function() {
            var src = $(this).attr('src');
            var alt = $(this).attr('alt') || 'Image Preview';
            $('#previewImageTarget').attr('src', src);
            $('#imagePreviewLabel').text(alt);
            var myModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            myModal.show();
        });

        // 2. Instance event click btn-delete
        $('#table-news').on('click', '.btn-delete', function(e) {
            e.preventDefault();
            var deleteUrl = $(this).attr('href');

            Swal.fire({
                title: 'Apakah anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });
</script>

<?php
$additional_js = ob_get_clean();

include __DIR__ . '/../../../includes/admin_footer.php';
?>