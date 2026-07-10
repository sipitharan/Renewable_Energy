<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

$year = $_GET['year'] ?? date('Y');

$sql = "
    SELECT MONTH(record_date) AS mn, SUM(energy_generated_kwh) AS total_energy
    FROM energy_records
    WHERE YEAR(record_date) = ?
    GROUP BY MONTH(record_date)
    ORDER BY MONTH(record_date)
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    die('Prepare failed: ' . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 's', $year);
if (!mysqli_stmt_execute($stmt)) {
    die('Execute failed: ' . mysqli_stmt_error($stmt));
}

mysqli_stmt_store_result($stmt);
mysqli_stmt_bind_result($stmt, $mn, $total_energy);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Monthly Report</h2>

    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="number" name="year" class="form-control" value="<?php echo htmlspecialchars($year); ?>" min="2000" max="2100">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary" type="submit">Filter</button>
        </div>
    </form>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <?php if (mysqli_stmt_num_rows($stmt) === 0): ?>
                <div class="alert alert-info mb-0">No monthly data found for this year.</div>
            <?php else: ?>
                <table class="table table-bordered table-hover">
                    <thead class="table-primary">
                        <tr>
                            <th>Month</th>
                            <th>Total Energy (kWh)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while (mysqli_stmt_fetch($stmt)): ?>
                            <tr>
                                <td><?php echo date('F', mktime(0, 0, 0, $mn, 10)); ?></td>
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