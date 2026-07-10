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

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=report_{$type}.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "<table border='1'>";

if ($type === 'daily') {
    $from = $_GET['from'] ?? date('Y-m-01');
    $to = $_GET['to'] ?? date('Y-m-d');

    echo "<tr><th>Date</th><th>Source</th><th>Total Energy (kWh)</th></tr>";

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

    while (mysqli_stmt_fetch($stmt)) {
        echo "<tr><td>" . htmlspecialchars($record_date) . "</td><td>" . htmlspecialchars($source_name) . "</td><td>" . number_format((float)$total_energy, 2) . "</td></tr>";
    }
}

if ($type === 'monthly') {
    $year = $_GET['year'] ?? date('Y');

    echo "<tr><th>Month</th><th>Total Energy (kWh)</th></tr>";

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

    while (mysqli_stmt_fetch($stmt)) {
        echo "<tr><td>" . date('F', mktime(0, 0, 0, $mn, 10)) . "</td><td>" . number_format((float)$total_energy, 2) . "</td></tr>";
    }
}

if ($type === 'yearly') {
    echo "<tr><th>Year</th><th>Total Energy (kWh)</th></tr>";

    $result = mysqli_query($conn, "
        SELECT YEAR(record_date) AS yr, SUM(energy_generated_kwh) AS total_energy
        FROM energy_records
        GROUP BY YEAR(record_date)
        ORDER BY YEAR(record_date) DESC
    ");
    if (!$result) die('Query failed: ' . mysqli_error($conn));

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>" . htmlspecialchars($row['yr']) . "</td><td>" . number_format((float)$row['total_energy'], 2) . "</td></tr>";
    }
}

echo "</table>";
exit;
?>