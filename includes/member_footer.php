<?php

/**
 * FILE: includes/member_footer.php
 * FUNGSI: Footer template untuk halaman member
 */
?>
</div>

<footer>
    <div class="footer clearfix mb-0 text-muted">
        <div class="float-start">
            <p><?php echo date('Y'); ?> &copy; Lab InlET</p>
        </div>
        <div class="float-end">
            <p>Politeknik Negeri Malang</p>
        </div>
    </div>
</footer>
</div>
</div>

<script src="<?php echo BASE_URL; ?>assets/mazer/compiled/js/app.js"></script>
<script src="<?php echo BASE_URL; ?>assets/mazer/extensions/jquery/jquery.min.js"></script>

<script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>

<script src="<?php echo BASE_URL; ?>assets/mazer/extensions/sweetalert2/sweetalert2.all.min.js"></script>

<script>
    $('#logout-link').on('click', function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, logout!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = href;
            }
        });
    });
    
    const flashAuth = document.getElementById("flash-data");

    if (flashAuth) {
        const type = flashAuth.getAttribute("data-type");
        const message = flashAuth.getAttribute("data-message");

        if (type === "authSuccess") {
            Swal.fire({
                toast: true,
                position: "bottom-end",
                icon: "success",
                title: message,
                showConfirmButton: false,
                timer: 2000,
                background: "#1e854d",
                color: "#fff",
                timerProgressBar: true,
            });
        }
    }
</script>

<?php if (isset($additional_js)) echo $additional_js; ?>
</body>

</html>