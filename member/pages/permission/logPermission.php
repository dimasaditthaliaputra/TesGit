<?php
// FILE: member/pages/permission/logPermission.php

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../helpers/functions.php';

$page_title = 'Permission History';
$use_datatables = true;

include __DIR__ . '/../../../includes/member_header.php';
?>

<div class="page-heading">
    <h3>Permission History</h3>
</div>

<section class="section">
    <div class="card border">
        <div class="card-body">
            <?php
            $message = '';
            $message_class = '';
            if (isset($_GET['success'])) {
                $message = sanitize($_GET['success']);
                $message_class = 'alert-success';
            }
            ?>
            <?php if ($message): ?>
                <div class="alert <?= $message_class ?>"><?= $message ?></div>
            <?php endif; ?>

            <table class="table table-striped table-bordered" id="table-permission-log">
                <thead>
                    <tr>
                        <th class="text-center">Date</th>
                        <th class="text-center">Type</th>
                        <th class="text-left">Reason Summary</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<div class="modal fade" id="permissionDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Permission Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-3">Date</dt>
                    <dd class="col-sm-9" id="detail-date"></dd>

                    <dt class="col-sm-3">Type</dt>
                    <dd class="col-sm-9" id="detail-type"></dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9"><span id="detail-status"></span></dd>

                    <dt class="col-sm-3">Reason</dt>
                    <dd class="col-sm-9" id="detail-reason" style="white-space: pre-wrap;"></dd>
                </dl>
                <hr>
                <h6>Proof Document:</h6>
                <div class="text-center" id="detail-proof-container">
                    <p id="detail-proof-text" class="text-muted">Loading proof...</p>
                    <a id="detail-proof-link" href="#" target="_blank" class="btn btn-sm btn-info d-none"><i class="bi bi-download"></i> Download Document</a>
                    <img src="" id="detail-proof-image" class="img-fluid rounded mt-2 d-none" style="max-height: 50vh;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php ob_start(); ?>
<script>
    function getStatusBadge(status) {
        let badgeClass = 'bg-secondary';
        switch (status) {
            case 'Pending':
                badgeClass = 'bg-warning text-dark';
                break;
            case 'Approved':
                badgeClass = 'bg-success';
                break;
            case 'Rejected':
                badgeClass = 'bg-danger';
                break;
        }
        return `<span class="badge ${badgeClass}">${status}</span>`;
    }

    $(document).ready(function() {
        var table = $('#table-permission-log').DataTable({
            "processing": true,
            // DataTables call untuk mengambil SEMUA log
            "ajax": {
                "url": "getDetails.php?action=getAll", 
                "type": "GET"
            },
            "columns": [{
                    data: "permission_date",
                    className: "text-center",
                    render: function(data) {
                        // Memastikan data adalah string tanggal yang valid sebelum diolah
                        if (data) {
                            // Mengganti '-' dengan '/' untuk kompatibilitas Safari/iOS
                            const dateString = data.replace(/-/g, '/');
                            return new Date(dateString).toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            });
                        }
                        return '';
                    }
                },
                {
                    data: "permission_type",
                    className: "text-center"
                },
                {
                    data: "permission_reason", // Mengambil reason penuh dari VIEW
                    render: function(data) {
                        // Memotong reason di frontend untuk ringkasan tabel
                        return data.length > 50 ? data.substring(0, 50) + '...' : data;
                    }
                },
                {
                    data: "permission_status",
                    className: "text-center",
                    render: function(data) {
                        return getStatusBadge(data);
                    }
                },
                {
                    data: "id",
                    className: "text-center",
                    orderable: false,
                    render: function(data, type, row) {
                        return `<button class="btn btn-sm btn-info btn-view-detail" data-id="${data}">
                                    <i class="bi bi-eye"></i> View
                                </button>`;
                    }
                }
            ]
        });

        // Handler klik tombol 'View'
        $('#table-permission-log').on('click', '.btn-view-detail', function() {
            const permissionId = $(this).data('id');
            const modal = $('#permissionDetailModal');
            // Pastikan UPLOAD_URL sudah terdefinisi dan benar di config.php
            const proofBaseUrl = '<?php echo UPLOAD_URL . 'permission_proofs/'; ?>';

            // Reset dan tampilkan loading state
            const loadingText = 'Loading...';
            $('#detail-date').text(loadingText);
            $('#detail-type').text(loadingText);
            $('#detail-status').html(getStatusBadge('Pending')); // Set default/loading status
            $('#detail-reason').text(loadingText);

            $('#detail-proof-text').text('Loading proof...').show();
            $('#detail-proof-link').addClass('d-none').attr('href', '#');
            $('#detail-proof-image').addClass('d-none').attr('src', '');

            modal.modal('show');

            // AJAX call untuk mengambil SATU detail berdasarkan ID
            $.ajax({
                url: 'getDetails.php',
                type: 'GET',
                data: {
                    id: permissionId,
                    action: 'getOne' // Parameter penting untuk memicu logika pengambilan satu data di getDetails.php
                },
                dataType: 'json',
                success: function(response) {
                    // response.data seharusnya hanya berisi SATU object detail log
                    if (response.success && response.data && response.data.length > 0) {
                        const data = response.data[0];

                        // Mengganti '-' dengan '/' untuk kompatibilitas Safari/iOS
                        const dateString = data.permission_date.replace(/-/g, '/');

                        $('#detail-date').text(new Date(dateString).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        }));

                        $('#detail-type').text(data.permission_type);
                        $('#detail-status').html(getStatusBadge(data.permission_status));
                        $('#detail-reason').text(data.permission_reason);

                        if (data.permission_proof) {
                            // data.permission_proof kini seharusnya berisi NAMA FILE YANG BENAR
                            const filePath = proofBaseUrl + data.permission_proof;
                            const proofFilename = data.permission_proof.toLowerCase();
                            const isImage = proofFilename.match(/\.(jpeg|jpg|png)$/);

                            // Cek apakah file benar-benar ada di server
                            $.ajax({
                                url: filePath,
                                type: 'HEAD',
                                success: function() {
                                    // FILE EXISTS
                                    $('#detail-proof-text').hide();

                                    if (isImage) {
                                        $('#detail-proof-image').attr('src', filePath).removeClass('d-none');
                                        $('#detail-proof-link').addClass('d-none');
                                    } else {
                                        // For PDF or other files
                                        $('#detail-proof-link').attr('href', filePath).removeClass('d-none');
                                        $('#detail-proof-image').addClass('d-none');
                                    }
                                },
                                error: function() {
                                    // FILE NOT EXISTS
                                    $('#detail-proof-text').text('Proof file not found on server. Please contact admin.').show();
                                    $('#detail-proof-link').addClass('d-none');
                                    $('#detail-proof-image').addClass('d-none');
                                }
                            });

                        } else {
                            $('#detail-proof-text').text('No proof document was provided.').show();
                            $('#detail-proof-link').addClass('d-none');
                            $('#detail-proof-image').addClass('d-none');
                        }
                    } else {
                        alert('Error fetching details: Permission ID not found or server error.');
                        modal.modal('hide');
                    }
                },
                error: function() {
                    alert('An error occurred while fetching permission details.');
                    modal.modal('hide');
                }
            });
        });
    });
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/member_footer.php';
?>