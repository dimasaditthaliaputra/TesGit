<?php
// Cek jika $db belum didefinisikan (karena footer di-include)
if (!isset($db)) {
    // Asumsi database.php sudah di-include di file utama
    try {
        require_once __DIR__ . '/../includes/database.php';
        $database = new Database();
        $db = $database->getConnection();
    } catch (Exception $e) {
        $db = null;
    }
}

$total_visits = "N/A";
if ($db) {
    try {
        // Refresh Materialized View
        $db->exec("REFRESH MATERIALIZED VIEW public.mv_dashboard_stats");

        // Ambil total_visits
        $query_stats = "SELECT total_visits FROM mv_dashboard_stats LIMIT 1";
        $stmt_stats = $db->query($query_stats);
        $stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

        if ($stats) {
            $total_visits = number_format($stats['total_visits']);
        }
    } catch (Exception $e) {
        error_log("Failed to fetch dashboard stats: " . $e->getMessage());
        $total_visits = "Error";
    }
}
?>

<footer class="footer bg-primary text-white py-5 mt-5">
    <div class="container">

        <div class="row mb-5">
            <div class="col-md-9 d-none d-md-block">
            </div>
            <div class="col-md-3 text-end d-none d-md-block">
                <div class="p-3 rounded-lg" style="background: rgba(255, 255, 255, 0.95); box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
                    <small class="text-secondary d-block mb-1 text-uppercase fw-bold">Site Statistics</small>
                    <h5 class="fw-bold mb-0" style="color: var(--primary-color);">
                        <i class="bi bi-eye-fill me-1"></i> <?php echo $total_visits; ?>
                    </h5>
                    <small class="text-muted d-block mt-1">Total Visits Recorded</small>
                </div>
            </div>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <h6 class="fw-bold mb-3">About</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">About InLET</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Mission & Vision</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Our History</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold mb-3">Research</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Research Areas</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Publications</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Projects</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold mb-3">Resources</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Facilities</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Equipment</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Library</a></li>
                </ul>
            </div>
            <div class="col-md-3">
                <h6 class="fw-bold mb-3">Connect</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">LinkedIn</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Twitter</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">GitHub</a></li>
                </ul>
            </div>
        </div>

        <hr class="bg-white-50">

        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="text-white-50 mb-0">&copy; 2025 Laboratorium Informasi dan Learning Engineering. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="text-white-50 mb-0">Privacy Policy | Terms of Service | Contact Us</p>
            </div>
        </div>
    </div>
</footer>