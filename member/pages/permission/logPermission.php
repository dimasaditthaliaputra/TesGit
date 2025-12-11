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
            "ajax": {
                // Menggunakan getAll.php untuk mendapatkan data log
                "url": "getDetails.php",
                "type": "GET"
            },
            "columns": [{
                    data: "permission_date",
                    className: "text-center",
                    render: function(data) {
                        return new Date(data).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        });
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
            const proofBaseUrl = '<?php echo UPLOAD_URL . 'permission_proofs/'; ?>';

            // --- RESET MODAL CONTENT & INITIALIZATION ---
            // Pastikan ID diset segera
            $('#detail-id').text(permissionId);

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

            $.ajax({
                url: 'getDetails.php',
                type: 'GET',
                data: {
                    id: permissionId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        const data = response.data[0];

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
                            const filePath = proofBaseUrl + data.permission_proof;
                            const isImage = data.permission_proof.toLowerCase().match(/\.(jpeg|jpg|png)$/);

                            // Cek apakah file benar-benar ada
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
                                        $('#detail-proof-link').attr('href', filePath).removeClass('d-none');
                                        $('#detail-proof-image').addClass('d-none');
                                    }
                                },
                                error: function() {
                                    // FILE NOT EXISTS
                                    $('#detail-proof-text').text('Proof file not found on server.').show();
                                    $('#detail-proof-link').addClass('d-none');
                                    $('#detail-proof-image').addClass('d-none');
                                }
                            });

                        } else {
                            $('#detail-proof-text').text('No proof document was provided.').show();
                        }
                    } else {
                        alert('Error fetching details: ' + response.message);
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