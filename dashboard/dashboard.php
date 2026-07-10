<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

$today = date('Y-m-d');

$totalEnergySql = "
    SELECT COALESCE(SUM(energy_generated_kwh), 0) AS total_energy
    FROM energy_records
    WHERE DATE(record_date) = CURDATE()
";
$totalEnergyQuery = mysqli_query($conn, $totalEnergySql);
$totalEnergy = 0;
if ($totalEnergyQuery) {
    $row = mysqli_fetch_assoc($totalEnergyQuery);
    $totalEnergy = $row['total_energy'] ?? 0;
}

$sourceCountSql = "SELECT COUNT(*) AS cnt FROM energy_sources";
$sourceCountQuery = mysqli_query($conn, $sourceCountSql);
$sourceCount = 0;
if ($sourceCountQuery) {
    $row = mysqli_fetch_assoc($sourceCountQuery);
    $sourceCount = $row['cnt'] ?? 0;
}

$recordCountSql = "
    SELECT COUNT(*) AS cnt
    FROM energy_records
    WHERE DATE(record_date) = CURDATE()
";
$recordCountQuery = mysqli_query($conn, $recordCountSql);
$recordCount = 0;
if ($recordCountQuery) {
    $row = mysqli_fetch_assoc($recordCountQuery);
    $recordCount = $row['cnt'] ?? 0;
}

$sourceStatsSql = "
    SELECT es.source_name, COALESCE(SUM(er.energy_generated_kwh), 0) AS total
    FROM energy_records er
    JOIN energy_sources es ON er.source_id = es.source_id
    WHERE DATE(er.record_date) = CURDATE()
    GROUP BY es.source_name
    ORDER BY es.source_name
";
$sourceStatsQuery = mysqli_query($conn, $sourceStatsSql);

$sourceLabels = [];
$sourceData = [];

if ($sourceStatsQuery) {
    while ($row = mysqli_fetch_assoc($sourceStatsQuery)) {
        $sourceLabels[] = $row['source_name'];
        $sourceData[] = (float)$row['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Renewable Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: #f8f9fa; }
        .topbar {
            background: #198754;
            color: white;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .topbar a {
            color: white;
            text-decoration: none;
            margin-left: 12px;
            font-weight: 500;
        }
        .topbar a:hover { text-decoration: underline; }
        .card-kpi {
            border: 0;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }
        .summary-card { min-height: 130px; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="fw-bold fs-5">
        <i class="fa-solid fa-solar-panel"></i> Renewable Dashboard
    </div>
    <div class="d-flex flex-wrap align-items-center">
        <a href="../energy/view_energy.php">Energy Records</a>
        <a href="../energy/add_energy.php">Add Record</a>
        <a href="../reports/daily_report.php">Daily Report</a>
        <a href="../reports/monthly_report.php">Monthly Report</a>
        <a href="../reports/yearly_report.php">Yearly Report</a>
        <a href="../authentication/logout.php">Logout</a>
    </div>
</div>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h2 class="mb-2">Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</h2>
        <div class="text-muted">Showing today’s records: <?php echo $today; ?></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card summary-card card-kpi bg-success text-white">
                <div class="card-body">
                    <h5><i class="fa-solid fa-bolt"></i> Today Energy Generated</h5>
                    <h2><?php echo number_format((float)$totalEnergy, 2); ?> kWh</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card summary-card card-kpi bg-primary text-white">
                <div class="card-body">
                    <h5><i class="fa-solid fa-database"></i> Energy Sources</h5>
                    <h2><?php echo (int)$sourceCount; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card summary-card card-kpi bg-warning text-dark">
                <div class="card-body">
                    <h5><i class="fa-solid fa-clipboard-list"></i> Today Records</h5>
                    <h2><?php echo (int)$recordCount; ?> records</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Today Energy by Source</h5>

                    <?php if (count($sourceLabels) > 0): ?>
                        <canvas id="sourcePieChart" height="260"></canvas>
                    <?php else: ?>
                        <div class="alert alert-info mb-0">No records found for today.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h5 class="card-title mb-3">Today Source Summary</h5>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Source</th>
                                    <th>Total kWh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($sourceLabels) > 0): ?>
                                    <?php foreach ($sourceLabels as $i => $label): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($label); ?></td>
                                            <td><?php echo number_format((float)$sourceData[$i], 2); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">No data for today</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="../energy/add_energy.php" class="btn btn-success btn-sm">Add Today Record</a>
                        <a href="../reports/daily_report.php" class="btn btn-outline-primary btn-sm">Open Daily Report</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (count($sourceLabels) > 0): ?>
<script>
const sourceLabels = <?php echo json_encode($sourceLabels); ?>;
const sourceData = <?php echo json_encode($sourceData); ?>;

new Chart(document.getElementById('sourcePieChart'), {
    type: 'pie',
    data: {
        labels: sourceLabels,
        datasets: [{
            data: sourceData,
            backgroundColor: ['#198754', '#0d6efd', '#ffc107', '#dc3545', '#6f42c1', '#20c997']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>