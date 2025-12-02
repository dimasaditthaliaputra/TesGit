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

    <!-- Bootstrap JS -->
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/jquery/jquery.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/mazer/compiled/js/app.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/static/js/pages/datatables.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/sweetalert2/sweetalert2.all.min.js"></script>
    <!-- jQuery -->

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <!-- Custom JS -->
     <script src="<?php echo ADMIN_URL; ?>assets/js/admin.js"></script>
    
    <?php if (isset($additional_js)) echo $additional_js; ?>
</body>
</html>