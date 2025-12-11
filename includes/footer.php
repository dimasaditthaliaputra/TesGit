<<<<<<< HEAD
<?php
// Cek jika $db belum didefinisikan
if (!isset($db)) {
    try {
        require_once __DIR__ . '/../includes/database.php';
        $database = new Database();
        $db = $database->getConnection();
    } catch (Exception $e) {
        $db = null;
    }
}

$total_visits = "N/A";
$today_visits = 0;

if ($db) {
    try {
        $query_stats = "SELECT total_visits FROM mv_dashboard_stats LIMIT 1";
        $stmt_stats = $db->query($query_stats);
        $stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

        if ($stats) {
            $total_visits = number_format($stats['total_visits']);
        }
    } catch (Exception $e) {
        error_log("Failed to fetch dashboard stats: " . $e->getMessage());
        $total_visits = "Error";
        $today_visits = "Error";
    }
}
?>

<footer class="footer bg-primary text-white py-5 mt-5">
    <div class="container">    
        
        <div class="row row-cols-1 row-cols-md-5 g-4 mb-4 text-start"> 
            
            <div class="col"> 
=======
<!-- Footer -->
<footer class="footer bg-primary py-5 mt-5">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-3">
>>>>>>> 0e24f584b5053c95cba43afbf843976a0e3b0321
                <h6 class="fw-bold mb-3">About</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">About InLET</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Mission & Vision</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Our History</a></li>
                </ul>
            </div>
            
            <div class="col">
                <h6 class="fw-bold mb-3">Research</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Research Areas</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Publications</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Projects</a></li>
                </ul>
            </div>
            
            <div class="col">
                <h6 class="fw-bold mb-3">Resources</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">Facilities</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Equipment</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Library</a></li>
                </ul>
            </div>
            
            <div class="col">
                <h6 class="fw-bold mb-3">Connect</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white-50 text-decoration-none">LinkedIn</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">Twitter</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none">GitHub</a></li>
                </ul>
            </div>
            
            <div class="col">
                <h6 class="fw-bold mb-3">Statistics</h6>
                
                <div class="p-3 rounded-lg text-start" style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); max-width: 250px;">
                    
                    <div class="row text-center">
                        <div class="col-6 border-end border-white-50">
                            <h4 class="fw-bold mb-0 text-white"><?php echo $total_visits; ?></h4>
                            <small class="text-white-50">All Views</small>
                        </div>
                        
                        <div class="col-6">
                            <h4 class="fw-bold mb-0 text-white"><?php echo $today_visits; ?></h4>
                            <small class="text-white-50">Today</small>
                        </div>
                    </div>
                </div>
                
                <div class="mt-3 pt-2 border-top border-white-50" style="max-width: 250px;">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-white-50 d-block mb-0">Total Visits</small>
                        <h6 class="fw-bold text-white mb-0">
                            <i class="bi bi-eye-fill me-1"></i> <?php echo $total_visits; ?>
                        </h6>
                    </div>
                </div>
            </div>
        </div>
        
        <hr class="bg-white-50">
        
        <div class="row align-items-center text-start text-md-center"> 
            <div class="col-md-6 mb-2 mb-md-0">
                <p class="text-white-50 mb-0">&copy; 2025 Laboratorium Informasi dan Learning Engineering.</p>
            </div>
            <div class="col-md-6"> 
                <p class="text-white-50 mb-0">Privacy Policy | Terms of Service | Contact Us</p>
            </div>
        </div>
    </div>
</footer>