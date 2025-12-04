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
    
    <!-- Mazer app.js - SKIP di halaman Summernote karena conflict -->
    <?php if (!isset($use_summernote) || !$use_summernote): ?>
        <script src="<?php echo BASE_URL; ?>assets/mazer/compiled/js/app.js"></script>
    <?php else: ?>
            
    <!-- Bootstrap JS -->
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Manual sidebar script untuk halaman Summernote -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar mobile
            const sidebarToggle = document.querySelector('.burger-btn');
            const sidebar = document.getElementById('sidebar');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    sidebar.classList.toggle('active');
                });
            }
            
            // Sidebar hide button
            const sidebarHide = document.querySelector('.sidebar-hide');
            if (sidebarHide && sidebar) {
                sidebarHide.addEventListener('click', function(e) {
                    e.preventDefault();
                    sidebar.classList.remove('active');
                });
            }
            
            // Submenu toggle
            document.querySelectorAll('.sidebar-item.has-sub > a').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parent = this.parentElement;
                    parent.classList.toggle('active');
                });
            });
        });
    </script>
    <?php endif; ?>

    <!-- DataTables - hanya load jika dibutuhkan -->
    <?php if (isset($use_datatables) && $use_datatables): ?>
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/mazer/static/js/pages/datatables.js"></script>
    <?php endif; ?>

    <!-- SweetAlert2 -->
    <script src="<?php echo BASE_URL; ?>assets/mazer/extensions/sweetalert2/sweetalert2.all.min.js"></script>
    
    <!-- Custom JS -->
    <script src="<?php echo ADMIN_URL; ?>assets/js/admin.js"></script>
    
    <!-- Additional JS from pages -->
    <?php if (isset($additional_js)) echo $additional_js; ?>
</body>
</html>