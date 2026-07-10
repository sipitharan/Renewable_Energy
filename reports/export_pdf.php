<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

$type = $_GET['type'] ?? 'daily';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Report PDF View</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background: #198754; color: #fff; }
    </style>
</head>
<body onload="window.print()">
<h2>Renewable Energy Report - <?php echo htmlspecialchars($type); ?></h2>

<?php if ($type === 'daily'): ?>
    <?php
    $from = $_GET['from'] ?? date('Y-m-01');
    $to = $_GET['to'] ?? date('Y-m-d');

    $stmt = mysqli_prepare($conn, "
        SELECT er.record_date, es.source_name, SUM(er.energy_generated_kwh) AS total_energy
        FROM energy_records er
        JOIN energy_sources es ON er.source_id = es.source_id
        WHERE er.record_date BETWEEN ? AND ?
        GROUP BY er.record_date, es.source_name
        ORDER BY er.record_date DESC, es.source_name ASC
    ");
    if (!$stmt) die('Prepare failed: ' . mysqli_error($conn));

    mysqli_stmt_bind_param($stmt, 'ss', $from, $to);
    if (!mysqli_stmt_execute($stmt)) die('Execute failed: ' . mysqli_stmt_error($stmt));
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $record_date, $source_name, $total_energy);
    ?>
    <p>From: <?php echo htmlspecialchars($from); ?> To: <?php echo htmlspecialchars($to); ?></p>
    <table>
        <tr><th>Date</th><th>Source</th><th>Total Energy (kWh)</th></tr>
        <?php while (mysqli_stmt_fetch($stmt)): ?>
            <tr>
                <td><?php echo htmlspecialchars($record_date); ?></td>
                <td><?php echo htmlspecialchars($source_name); ?></td>
                <td><?php echo number_format((float)$total_energy, 2); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<?php if ($type === 'monthly'): ?>
    <?php
    $year = $_GET['year'] ?? date('Y');
    $stmt = mysqli_prepare($conn, "
        SELECT MONTH(record_date) AS mn, SUM(energy_generated_kwh) AS total_energy
        FROM energy_records
        WHERE YEAR(record_date) = ?
        GROUP BY MONTH(record_date)
        ORDER BY MONTH(record_date)
    ");
    if (!$stmt) die('Prepare failed: ' . mysqli_error($conn));

    mysqli_stmt_bind_param($stmt, 's', $year);
    if (!mysqli_stmt_execute($stmt)) die('Execute failed: ' . mysqli_stmt_error($stmt));
    mysqli_stmt_store_result($stmt);
    mysqli_stmt_bind_result($stmt, $mn, $total_energy);
    ?>
    <p>Year: <?php echo htmlspecialchars($year); ?></p>
    <table>
        <tr><th>Month</th><th>Total Energy (kWh)</th></tr>
        <?php while (mysqli_stmt_fetch($stmt)): ?>
            <tr>
                <td><?php echo date('F', mktime(0, 0, 0, $mn, 10)); ?></td>
                <td><?php echo number_format((float)$total_energy, 2); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<?php if ($type === 'yearly'): ?>
    <?php
    $result = mysqli_query($conn, "
        SELECT YEAR(record_date) AS yr, SUM(energy_generated_kwh) AS total_energy
        FROM energy_records
        GROUP BY YEAR(record_date)
        ORDER BY YEAR(record_date) DESC
    ");
    if (!$result) die('Query failed: ' . mysqli_error($conn));
    ?>
    <table>
        <tr><th>Year</th><th>Total Energy (kWh)</th></tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['yr']); ?></td>
                <td><?php echo number_format((float)$row['total_energy'], 2); ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

</body>
</html>
<?php exit; ?>