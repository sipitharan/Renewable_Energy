<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

$sql = "
    SELECT YEAR(record_date) AS yr, SUM(energy_generated_kwh) AS total_energy
    FROM energy_records
    GROUP BY YEAR(record_date)
    ORDER BY YEAR(record_date) DESC
";

$result = mysqli_query($conn, $sql);
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yearly Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Yearly Report</h2>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <?php if (mysqli_num_rows($result) === 0): ?>
                <div class="alert alert-info mb-0">No yearly data found.</div>
            <?php else: ?>
                <table class="table table-bordered table-hover">
                    <thead class="table-warning">
                        <tr>
                            <th>Year</th>
                            <th>Total Energy (kWh)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['yr']); ?></td>
                                <td><?php echo number_format((float)$row['total_energy'], 2); ?></td>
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