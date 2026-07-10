<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../authentication/login.php');
    exit;
}

$totalEnergyQuery = mysqli_query($conn, "SELECT SUM(energy_generated_kwh) AS total_energy FROM energy_records");
$totalEnergy = mysqli_fetch_assoc($totalEnergyQuery)['total_energy'] ?? 0;

$sourceQuery = mysqli_query($conn, "SELECT es.source_name, SUM(er.energy_generated_kwh) AS total_energy FROM energy_records er JOIN energy_sources es ON er.source_id = es.source_id GROUP BY es.source_name ORDER BY es.source_name");
$labels = [];
$data = [];
while ($row = mysqli_fetch_assoc($sourceQuery)) {
    $labels[] = $row['source_name'];
    $data[] = $row['total_energy'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 bg-success text-white p-3 min-vh-100">
            <h4 class="mb-4"><i class="fa-solid fa-solar-panel"></i> Admin</h4>
            <a href="index.php" class="d-block text-white mb-2 text-decoration-none">Dashboard</a>
            <a href="manage_users.php" class="d-block text-white mb-2 text-decoration-none">Manage Users</a>
            <a href="manage_sources.php" class="d-block text-white mb-2 text-decoration-none">Manage Sources</a>
            <a href="logs.php" class="d-block text-white mb-2 text-decoration-none">View Logs</a>
            <a href="analytics.php" class="d-block text-white mb-2 text-decoration-none">Analytics</a>
            <a href="../authentication/logout.php" class="d-block text-white text-decoration-none">Logout</a>
        </div>

        <div class="col-md-10 p-4">
            <h2 class="mb-4">Analytics</h2>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white shadow-sm border-0">
                        <div class="card-body">
                            <h6>Total Energy Generated</h6>
                            <h2><?php echo number_format($totalEnergy, 2); ?> kWh</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5>Source-wise Energy Distribution</h5>
                    <canvas id="energyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const labels = <?php echo json_encode($labels); ?>;
const data = <?php echo json_encode($data); ?>;

new Chart(document.getElementById('energyChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Energy Generated (kWh)',
            data: data,
            backgroundColor: '#198754'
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
</body>
</html>