<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/report_errors.log');

session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

echo "Report file loaded<br>";

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$sql = "
    SELECT er.record_date, es.source_name, SUM(er.energy_generated_kwh) AS total_energy
    FROM energy_records er
    JOIN energy_sources es ON er.source_id = es.source_id
    WHERE er.record_date BETWEEN ? AND ?
    GROUP BY er.record_date, es.source_name
    ORDER BY er.record_date DESC, es.source_name ASC
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die('Prepare failed: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 'ss', $from, $to);
if (!mysqli_stmt_execute($stmt)) {
    die('Execute failed: ' . mysqli_stmt_error($stmt));
}

mysqli_stmt_store_result($stmt);

mysqli_stmt_bind_result($stmt, $record_date, $source_name, $total_energy);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Daily Report</h2>
        <div>
            <a href="export_excel.php?type=daily&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>" class="btn btn-success btn-sm">Export Excel</a>
            <a href="export_pdf.php?type=daily&from=<?php echo urlencode($from); ?>&to=<?php echo urlencode($to); ?>" class="btn btn-danger btn-sm">Export PDF</a>
            <a href="../dashboard/dashboard.php" class="btn btn-secondary btn-sm">Back</a>
        </div>
    </div>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="date" name="from" class="form-control" value="<?php echo htmlspecialchars($from); ?>">
        </div>
        <div class="col-md-4">
            <input type="date" name="to" class="form-control" value="<?php echo htmlspecialchars($to); ?>">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary" type="submit">Filter</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <?php if (mysqli_stmt_num_rows($stmt) === 0): ?>
                <div class="alert alert-info mb-0">No report data found for this date range.</div>
            <?php else: ?>
                <table class="table table-bordered table-hover">
                    <thead class="table-success">
                        <tr>
                            <th>Date</th>
                            <th>Source</th>
                            <th>Total Energy (kWh)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while (mysqli_stmt_fetch($stmt)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($record_date); ?></td>
                                <td><?php echo htmlspecialchars($source_name); ?></td>
                                <td><?php echo number_format((float)$total_energy, 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>