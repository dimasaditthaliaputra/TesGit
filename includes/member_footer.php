<?php
/**
 * FILE: includes/member_footer.php
 * FUNGSI: Footer template untuk halaman member
 */
?>
            </div> <footer>
                <div class="footer clearfix mb-0 text-muted">
                    <div class="float-start">
                        <p><?php echo date('Y'); ?> &copy; Lab InlET</p>
                    </div>
                    <div class="float-end">
                        <p>Politeknik Negeri Malang</p>
                    </div>
                </div>
            </footer>
        </div> </div> <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="<?php echo BASE_URL; ?>assets/mazer/compiled/js/app.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/jquery/jquery.min.js"></script>
    
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/sweetalert2/sweetalert2.all.min.js"></script>
    
    <?php if (isset($additional_js)) echo $additional_js; ?>
</body>
</html>