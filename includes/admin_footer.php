<?php

/**
 * FILE: includes/admin_footer.php
 * FUNGSI: Footer template untuk halaman admin
 */
?>
</div> <!-- End page-content -->

<footer>
    <div class="footer clearfix mb-0 text-muted">
        <div class="float-start">
            <p><?php echo date('Y'); ?> &copy; Lab InlET</p>
        </div>
        <div class="float-end">
            <p>Powered by <span class="text-danger"><i class="fas fa-heart"></i></span> Lab InlET</p>
        </div>
    </div>
</footer>
</div> <!-- End main -->
</div> <!-- End app -->

<!-- jQuery HARUS PERTAMA -->
<script src="<?php echo BASE_URL; ?>assets/mazer/extensions/jquery/jquery.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/mazer/compiled/js/app.js"></script>

<!-- DataTables - hanya load jika dibutuhkan -->
<?php if (isset($use_datatables) && $use_datatables): ?>
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/static/js/pages/datatables.js"></script>
<?php endif; ?>

<script src="<?php echo BASE_URL; ?>assets/mazer/extensions/choices.js/public/assets/scripts/choices.js"></script>
<script src="<?php echo BASE_URL; ?>assets/mazer/static/js/pages/form-element-select.js"></script>

<!-- SweetAlert2 -->
<script src="<?php echo BASE_URL; ?>assets/mazer/extensions/sweetalert2/sweetalert2.all.min.js"></script>

<!-- Custom JS -->
<script src="<?php echo ADMIN_URL; ?>assets/js/admin.js"></script>

<script>
    const flashAuth = document.getElementById("flash-data");

    if (flashAuth) {
        const type = flashAuth.getAttribute("data-type");
        const message = flashAuth.getAttribute("data-message");

        if (type === "authSuccess") {
            Swal.fire({
                toast: true,
                position: "top-end",
                icon: "success",
                title: message,
                showConfirmButton: false,
                timer: 2000,
                background: "#1e293b",
                color: "#fff",
                timerProgressBar: true,
            });
        }
    }
</script>

<!-- Additional JS from pages -->
<?php if (isset($additional_js)) echo $additional_js; ?>
</body>

</html>