<?php

/**
 * FILE: admin/pages/pilar/index.php
 * FUNCTION: Page to display list of pillars with DataTables
 */

require_once __DIR__ . '/../../../includes/config.php';

$page_title = 'Pilar Data';
$use_datatables = true;

include __DIR__ . '/../../../includes/admin_header.php';
?>

<style>
    #table-pilar img {
        cursor: pointer;
        transition: transform 0.2s;
        border-radius: 5px;
    }

    #table-pilar img:hover {
        transform: scale(1.05);
        opacity: 0.8;
    }
</style>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Pilar Data</h3>
                <p class="text-subtitle text-muted">Manage Lab pilar data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pilar</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Pilar List</h5>
                    <a href="<?php echo ADMIN_URL; ?>pages/pilar/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Pilar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="table-pilar">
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
                <div class="modal-body text-center">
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
                titleText = 'Success!';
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

        $("#table-pilar").DataTable({
            "processing": true,
            "serverSide": false,
            "ajax": "<?php echo ADMIN_URL . 'pages/pilar/getAll.php'; ?>",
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
                                <a href="<?php echo ADMIN_URL; ?>pages/pilar/edit.php?id=${row.id}" 
                                   class="btn btn-sm btn-warning" 
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="<?php echo ADMIN_URL; ?>pages/pilar/delete.php?id=${row.id}" 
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
                "zeroRecords": "No pilar data available",
                "emptyTable": "No pilar data available",
                "paginate": {
                    "first": "First",
                    "last": "Last",
                    "next": "Next",
                    "previous": "Previous"
                }
            }
        });

        $('#table-pilar').on('click', 'img', function() {
            var src = $(this).attr('src');
            var alt = $(this).attr('alt') || 'Image Preview';

            $('#previewImageTarget').attr('src', src);
            $('#imagePreviewLabel').text(alt);

            var myModal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
            myModal.show();
        });

        $('#table-pilar').on('click', '.btn-delete', function(e) {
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