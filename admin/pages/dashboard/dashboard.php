<?php

/**
 * FILE: admin/pages/dashboard/dashboard.php
 * FUNGSI: Halaman dashboard admin dengan statistik dan grafik
 */

// --- 1. REQUIRE FOUNDATIONAL FILES ---
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../includes/database.php';

// --- 2. DEKLARASI JUDUL HALAMAN ---
$page_title = 'Dashboard';

// --- 3. LOGIKA BACKEND & PENGAMBILAN DATA ---
$database = new Database();
$db = $database->getConnection();
$total_projects = $total_equipments = $total_news = $total_products = 0;
$total_pilar = $total_lab_members = $total_visits = $total_staff = 0;
$chart_data = array_fill(0, 12, 0);
$country_stats = [];

try {
    // Ambil SEMUA statistik
    // ... (Kode pengambilan data statistik dan chart Anda)
    $db->exec("REFRESH MATERIALIZED VIEW mv_dashboard_stats");
    $stmt = $db->query("SELECT * FROM mv_dashboard_stats");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $total_projects    = $stats['total_projects'] ?? 0;
    $total_equipments  = $stats['total_equipments'] ?? 0;
    $total_news        = $stats['total_news'] ?? 0;
    $total_products    = $stats['total_products'] ?? 0;
    $total_pilar       = $stats['total_pilar'] ?? 0;
    $total_lab_members = $stats['total_lab_members'] ?? 0;
    $total_visits      = $stats['total_visits'] ?? 0;
    $total_staff       = $stats['total_staff'] ?? 0;

    // Ambil Data Chart
    $stmt_chart = $db->query("SELECT month, total_visits FROM mv_visitor_chart");
    while ($row = $stmt_chart->fetch(PDO::FETCH_ASSOC)) {
        $chart_data[$row['month'] - 1] = $row['total_visits'];
    }

    // Ambil Statistik Negara
    $query_country = "SELECT country, COUNT(*) as total FROM visitors GROUP BY country ORDER BY total DESC LIMIT 10";
    $stmt_country = $db->prepare($query_country);
    $stmt_country->execute();
    $country_stats = $stmt_country->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Di lingkungan produksi, log error ini, jangan tampilkan ke user.
    // Error dataabase: $e->getMessage()
}

// -------------------------------------------------------------
// --- 4. PREPARE VARIABEL CSS TAMBAHAN (HARUS SEBELUM HEADER) ---
// -------------------------------------------------------------
$additional_css = '
<style>
.stats-icon {
    width: 3rem;
    height: 3rem;
    border-radius: 0.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
.stats-icon.purple { background-color: rgba(108, 92, 231, 0.12); color: #6c5ce7; }
.stats-icon.blue { background-color: rgba(52, 152, 219, 0.12); color: #3498db; }
.stats-icon.green { background-color: rgba(39, 174, 96, 0.12); color: #27ae60; }
.stats-icon.red { background-color: rgba(231, 76, 60, 0.12); color: #e74c3c; }
</style>
';

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <h3>Dashboard</h3>
</div>

<div class="page-content">
    <section class="row">
        <div class="col-12 col-lg-12">

            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon purple mb-2">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Project</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_projects); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2">
                                        <i class="fas fa-newspaper"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Equipment</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_equipments); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2">
                                        <i class="fas fa-microchip"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total News</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_news); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 col-lg-12 col-xl-12 col-xxl-5 d-flex justify-content-start">
                                    <div class="stats-icon red mb-2">
                                        <i class="fas fa-box"></i>
                                    </div>
                                </div>
                                <div class="col-md-8 col-lg-12 col-xl-12 col-xxl-7">
                                    <h6 class="text-muted font-semibold">Total Product</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_products); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 d-flex justify-content-start">
                                    <div class="stats-icon purple mb-2"><i class="fas fa-handshake"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Pillar</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_pilar); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 d-flex justify-content-start">
                                    <div class="stats-icon blue mb-2"><i class="fas fa-columns"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Lab Member</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_lab_members); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 d-flex justify-content-start">
                                    <div class="stats-icon green mb-2"><i class="fas fa-door-open"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Visitor</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_visits); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3 col-md-6">
                    <div class="card border">
                        <div class="card-body px-4 py-4-5">
                            <div class="row">
                                <div class="col-md-4 d-flex justify-content-start">
                                    <div class="stats-icon red mb-2"><i class="fas fa-tools"></i></div>
                                </div>
                                <div class="col-md-8">
                                    <h6 class="text-muted font-semibold">Total Staff</h6>
                                    <h6 class="font-extrabold mb-0"><?php echo number_format($total_staff); ?></h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12 col-lg-8">
                    <div class="card border">
                        <div class="card-header">
                            <h4>Statistik Pengunjung Website (<?php echo date('Y'); ?>)</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="d-flex align-items-center mt-4">
                                        <div class="stats-icon blue mb-2 me-3">
                                            <i class="fas fa-eye"></i>
                                        </div>
                                        <div>
                                            <h6 class="text-muted font-semibold">Total Pengunjung</h6>
                                            <h4 class="font-extrabold mb-0"><?php echo number_format($total_visits); ?></h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div id="chart-profile-visit"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card border">
                        <div class="card-header">
                            <h4>Pengunjung per Negara</h4>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
                                <table class="table table-striped table-bordered mb-0">
                                    <thead>
                                        <tr>
                                            <th class="ps-4">Negara</th>
                                            <th class="text-end pe-4">Jml</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($country_stats)): ?>
                                            <tr>
                                                <td colspan="2" class="text-center py-3 text-muted">Belum ada data.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($country_stats as $row): ?>
                                                <tr>
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <i class="fas fa-globe me-2 text-secondary"></i>
                                                            <span class="text-truncate" style="max-width: 150px;">
                                                                <?php echo htmlspecialchars($row['country']); ?>
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td class="text-end pe-4 fw-bold">
                                                        <?php echo number_format($row['total']); ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<?php
// -----------------------------------------------------------------
// --- 7. PREPARE VARIABEL JAVASCRIPT TAMBAHAN (HARUS SEBELUM FOOTER) ---
// -----------------------------------------------------------------
// $additional_js didefinisikan di sini. Semua tag <script> harus ada di sini.
$additional_js = "
    <script src=\"" . BASE_URL . "assets/mazer/extensions/apexcharts/apexcharts.min.js\"></script>
    <script>
        // Data dari PHP
        var chartData = " . json_encode(array_values($chart_data)) . ";
        
        var optionsProfileVisit = {
            annotations: {
                position: 'back'
            },
            dataLabels: {
                enabled: false
            },
            chart: {
                type: 'bar',
                height: 300
            },
            fill: {
                opacity: 1
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: false,
                }
            },
            series: [{
                name: 'Kunjungan',
                data: chartData
            }],
            colors: '#435ebe',
            xaxis: {
                categories: [\"Jan\", \"Feb\", \"Mar\", \"Apr\", \"May\", \"Jun\", \"Jul\", \"Aug\", \"Sep\", \"Oct\", \"Nov\", \"Dec\"],
            },
        };
        
        var chart = new ApexCharts(document.querySelector(\"#chart-profile-visit\"), optionsProfileVisit);
        chart.render();
    </script>
";

// -----------------------------------------------------------------
// --- 8. INCLUDE ADMIN FOOTER (Menutup tag </body> dan </html>) ---
// -----------------------------------------------------------------
include __DIR__ . '/../../../includes/admin_footer.php';
?>