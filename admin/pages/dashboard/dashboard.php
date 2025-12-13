<?php
require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../includes/database.php';

$page_title = 'Dashboard Overview';

$database = new Database();
$db = $database->getConnection();

$total_projects = $total_equipments = $total_news = $total_products = 0;
$total_pilar = $total_lab_members = $total_visits = $total_staff = 0;
$country_stats = [];

$analytics_daily = [];
$analytics_monthly = [];
$daily_labels = [];
$daily_values = [];
$monthly_labels = [];
$monthly_values = [];

try {
    $db->exec("REFRESH MATERIALIZED VIEW mv_dashboard_stats");
    $stmt = $db->query("SELECT * FROM mv_dashboard_stats");
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    $total_projects     = $stats['total_projects'] ?? 0;
    $total_equipments   = $stats['total_equipments'] ?? 0;
    $total_news         = $stats['total_news'] ?? 0;
    $total_products     = $stats['total_products'] ?? 0;
    $total_pilar        = $stats['total_pilar'] ?? 0;
    $total_lab_members  = $stats['total_lab_members'] ?? 0;
    $total_visits       = $stats['total_visits'] ?? 0;
    $total_staff        = $stats['total_staff'] ?? 0;

    $query_country = "SELECT country_region, COUNT(*) as total FROM visitors GROUP BY country_region ORDER BY total DESC LIMIT 10";
    $stmt_country = $db->prepare($query_country);
    $stmt_country->execute();
    $country_stats = $stmt_country->fetchAll(PDO::FETCH_ASSOC);

    $query_analytics = "SELECT * FROM vw_visitor_analytics ORDER BY visit_date ASC";
    $stmt_analytics = $db->prepare($query_analytics);
    $stmt_analytics->execute();
    $raw_analytics = $stmt_analytics->fetchAll(PDO::FETCH_ASSOC);

    if ($raw_analytics) {
        foreach ($raw_analytics as $row) {
            $date_key = $row['visit_date'];
            if (!isset($analytics_daily[$date_key])) {
                $analytics_daily[$date_key] = 0;
            }
            $analytics_daily[$date_key] += (int)$row['total_visits'];

            $month_key = date('Y-m', strtotime($row['visit_month']));
            if (!isset($analytics_monthly[$month_key])) {
                $analytics_monthly[$month_key] = 0;
            }
            $analytics_monthly[$month_key] += (int)$row['total_visits'];
        }

        foreach ($analytics_daily as $date => $total) {
            $daily_labels[] = date('d M', strtotime($date));
            $daily_values[] = $total;
        }

        foreach ($analytics_monthly as $mbox => $total) {
            $monthly_labels[] = date('M Y', strtotime($mbox . '-01'));
            $monthly_values[] = $total;
        }
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$additional_css = '
<style>
    :root {
        --bs-card-border-color: #f0f2f5;
        --card-shadow: 0 5px 20px rgba(0,0,0,0.03);
        --hover-transform: translateY(-5px);
    }
    .page-heading h3 { font-weight: 700; color: #34495e; letter-spacing: -0.5px; }
    .card-modern {
        border: 1px solid var(--bs-card-border-color);
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        background: #fff;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        overflow: hidden;
        height: 100%;
    }
    .card-modern:hover {
        transform: var(--hover-transform);
        box-shadow: 0 15px 30px rgba(0,0,0,0.06);
        border-color: rgba(67, 94, 190, 0.2);
    }
    .stat-card-body { padding: 1.5rem; position: relative; }
    .stat-title { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; color: #8898aa; font-weight: 600; margin-bottom: 0.5rem; }
    .stat-value { font-size: 1.75rem; font-weight: 800; color: #2d3436; margin-bottom: 0; line-height: 1.2; }
    .stat-icon-wrapper {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        opacity: 0.8;
    }
    .bg-light-primary { background: rgba(67, 94, 190, 0.1); color: #435ebe; }
    .bg-light-success { background: rgba(87, 202, 133, 0.1); color: #57ca85; }
    .bg-light-warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .bg-light-danger  { background: rgba(255, 91, 92, 0.1); color: #ff5b5c; }
    .bg-light-info    { background: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
    
    .chart-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .chart-title { font-size: 1.1rem; font-weight: 700; color: #34495e; }
    .chart-subtitle { font-size: 0.85rem; color: #a0aec0; }
    
    .table-modern { width: 100%; }
    .table-modern td, .table-modern th { padding: 12px 0; border-bottom: 1px solid #f2f4f8; vertical-align: middle; }
    .table-modern tr:last-child td { border-bottom: none; }
    .country-flag { width: 32px; height: 32px; background: #f8f9fa; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 12px; color: #adb5bd; }
    .country-name { font-weight: 600; display: block; }
    .country-count { font-weight: 700; }
    .custom-scroll { max-height: 350px; overflow-y: auto; padding-right: 5px; }
    .custom-scroll::-webkit-scrollbar { width: 4px; }
    .custom-scroll::-webkit-scrollbar-thumb { background-color: #e2e6ea; border-radius: 4px; }

    .btn-toggle {
        border: none;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    .btn-toggle:hover { color: #435ebe; }
    .btn-toggle.active {
        background-color: #fff;
        color: #435ebe;
        box-shadow: 0 2px 5px rgba(0,0,0,0.08);
    }

   .apexcharts-tooltip {
  background: #ffffff !important;
  border: 1px solid #f0f2f5 !important;
  box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
  border-radius: 10px !important;
  font-family: inherit !important;
}

.apexcharts-tooltip-title {
  background: #f8f9fa !important;
  border-bottom: 1px solid #eee !important;
  color: #6c757d !important;
  font-size: 0.75rem !important;
  font-weight: 500 !important;
  padding: 6px 10px !important;
}

.apexcharts-tooltip-text {
  padding: 6px 0 !important;
}

.apexcharts-tooltip-text-y-label,
.apexcharts-tooltip-text-y-series {
  color: #435ebe !important;
  font-weight: 400 !important;
  font-size: 0.8rem !important;
}

.apexcharts-tooltip-text-y-value {
  color: #435ebe !important;
  font-weight: 400 !important;
  font-size: 0.8rem !important;
}
 
.btn-primary {
  background-color: var(--primary-color) !important;
  color: #fff !important;
  transition: all 0.3s ease-in-out;
}

.btn-primary:hover {
  transform: scale(1.1);
  background-color: var(--primary-dark) !important;
}

</style>
';

include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h3>Dashboard Overview</h3>
            <p class="text-muted mb-0">Real-time statistics of website & laboratory performance.</p>
        </div>
        <div class="d-none d-md-block">
            <button class="btn btn-primary btn-sm rounded-pill px-4 shadow-sm" onclick="location.reload()">
                <i class="fas fa-sync-alt me-2"></i> Refresh Data
            </button>
        </div>
    </div>
</div>

<div class="page-content mb-4">
    <section class="row g-4 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">Total Project</div>
                    <h2 class="stat-value"><?php echo number_format($total_projects); ?></h2>
                    <div class="stat-icon-wrapper bg-light-primary"><i class="fas fa-briefcase"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">Equipment</div>
                    <h2 class="stat-value"><?php echo number_format($total_equipments); ?></h2>
                    <div class="stat-icon-wrapper bg-light-info"><i class="fas fa-tools"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">News / Articles</div>
                    <h2 class="stat-value"><?php echo number_format($total_news); ?></h2>
                    <div class="stat-icon-wrapper bg-light-success"><i class="fas fa-newspaper"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">Products</div>
                    <h2 class="stat-value"><?php echo number_format($total_products); ?></h2>
                    <div class="stat-icon-wrapper bg-light-danger"><i class="fas fa-box-open"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">Pillars</div>
                    <h2 class="stat-value"><?php echo number_format($total_pilar); ?></h2>
                    <div class="stat-icon-wrapper bg-light-warning"><i class="fas fa-columns"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">Lab Members</div>
                    <h2 class="stat-value"><?php echo number_format($total_lab_members); ?></h2>
                    <div class="stat-icon-wrapper bg-light-primary"><i class="fas fa-users"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">Total Staff</div>
                    <h2 class="stat-value"><?php echo number_format($total_staff); ?></h2>
                    <div class="stat-icon-wrapper bg-light-info"><i class="fas fa-id-card-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card-modern">
                <div class="stat-card-body">
                    <div class="stat-title">Total Visits</div>
                    <h2 class="stat-value"><?php echo number_format($total_visits); ?></h2>
                    <div class="stat-icon-wrapper bg-light-success"><i class="fas fa-chart-line"></i></div>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card-modern h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="chart-title mb-1">Visitor Analytics</h5>
                            <div class="chart-subtitle text-muted small">Website visitor trends</div>
                        </div>
                        <div class="bg-light p-1 rounded-pill d-inline-flex">
                            <button class="btn btn-sm btn-toggle rounded-pill px-3 active" id="btn-daily" onclick="updateChart('daily')">Daily</button>
                            <button class="btn btn-sm btn-toggle rounded-pill px-3" id="btn-monthly" onclick="updateChart('monthly')">Monthly</button>
                        </div>
                    </div>
                    <div id="chart-visitor-analytics"></div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card-modern h-100">
                <div class="card-body p-4">
                    <div class="chart-header mb-3">
                        <div>
                            <div class="chart-title">Top Locations</div>
                            <div class="chart-subtitle">Visitors by Country</div>
                        </div>
                    </div>
                    <div class="custom-scroll">
                        <table class="table-modern">
                            <tbody>
                                <?php if (empty($country_stats)): ?>
                                    <tr>
                                        <td class="text-center text-dark py-4">No visitor data yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($country_stats as $index => $row): ?>
                                        <tr>
                                            <td width="50">
                                                <div class="country-flag"><i class="fas fa-globe text-primary"></i></div>
                                            </td>
                                            <td>
                                                <span class="country-name text-dark"><?php echo htmlspecialchars($row['country_region']); ?></span>
                                                <div class="progress mt-1" style="height: 4px; width: 80%;">
                                                    <div class="progress-bar <?php echo $index < 3 ? 'bg-primary' : 'bg-secondary'; ?>" role="progressbar" style="width: <?php echo rand(30, 90); ?>%; opacity: 0.7;"></div>
                                                </div>
                                            </td>
                                            <td class="text-end"><span class="country-count text-primary"><?php echo number_format($row['total']); ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
ob_start();
?>

<script src="<?php echo BASE_URL ?>assets/mazer/extensions/apexcharts/apexcharts.min.js"></script>

<script>
    const chartData = {
        daily: {
            categories: <?php echo json_encode(array_values($daily_labels)); ?>,
            series: <?php echo json_encode(array_values($daily_values)); ?>
        },
        monthly: {
            categories: <?php echo json_encode(array_values($monthly_labels)); ?>,
            series: <?php echo json_encode(array_values($monthly_values)); ?>
        }
    };

    var optionsVisitor = {
        series: [{
            name: 'Visits',
            data: chartData.daily.series
        }],
        chart: {
            type: 'area',
            height: 350,
            toolbar: {
                show: false
            },
            zoom: {
                enabled: false
            },
            fontFamily: 'inherit'
        },
        colors: ['#435ebe'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.4,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth',
            width: 3
        },
        xaxis: {
            categories: chartData.daily.categories,
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },
            labels: {
                style: {
                    colors: '#a0aec0',
                    fontSize: '12px'
                }
            },
            tooltip: {
                enabled: false
            }
        },
        yaxis: {
            labels: {
                style: {
                    colors: '#a0aec0',
                    fontSize: '12px'
                },
                formatter: function(val) {
                    return val.toFixed(0)
                }
            }
        },
        grid: {
            borderColor: '#f1f3f5',
            strokeDashArray: 4,
            yaxis: {
                lines: {
                    show: true
                }
            },
            xaxis: {
                lines: {
                    show: false
                }
            },
            padding: {
                top: 0,
                right: 0,
                bottom: 0,
                left: 10
            }
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function(val) {
                    return val + " users";
                }
            }
        }
    };

    var chartElement = document.querySelector("#chart-visitor-analytics");
    if (chartElement) {
        var chart = new ApexCharts(chartElement, optionsVisitor);
        chart.render();
    }

    function updateChart(mode) {
        document.getElementById('btn-daily').classList.remove('active');
        document.getElementById('btn-monthly').classList.remove('active');
        document.getElementById('btn-' + mode).classList.add('active');

        var newData = (mode === 'daily') ? chartData.daily : chartData.monthly;
        var newType = (mode === 'daily') ? 'area' : 'bar';
        var newStroke = (mode === 'daily') ? 'smooth' : 'straight';

        chart.updateOptions({
            chart: {
                type: newType
            },
            stroke: {
                curve: newStroke
            },
            xaxis: {
                categories: newData.categories
            }
        });

        chart.updateSeries([{
            data: newData.series
        }]);
    }
</script>

<?php
$additional_js = ob_get_clean();
include __DIR__ . '/../../../includes/admin_footer.php';
?>