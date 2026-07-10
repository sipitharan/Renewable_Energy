<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

$records = mysqli_query($conn, 'SELECT er.*, es.source_name, u.full_name FROM energy_records er JOIN energy_sources es ON er.source_id = es.source_id JOIN users u ON er.recorded_by = u.user_id ORDER BY er.record_date DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Energy Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-success">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1"><i class="fa-solid fa-solar-panel"></i> Renewable Portal</span>
        <div>
            <a href="../dashboard/dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="../authentication/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="fa-solid fa-table"></i> Energy Records</h2>
        <a href="add_energy.php" class="btn btn-success"><i class="fa-solid fa-plus"></i> Add Record</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <?php if (mysqli_num_rows($records) === 0): ?>
                <div class="alert alert-info">No energy records found. Click "Add Record" to create one.</div>
            <?php else: ?>
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Source</th>
                            <th>Date</th>
                            <th>Energy (kWh)</th>
                            <th>Hours</th>
                            <th>Efficiency %</th>
                            <th>Carbon Offset</th>
                            <th>Recorded By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($records)): ?>
                        <tr>
                            <td><?php echo $row['record_id']; ?></td>
                            <td><?php echo htmlspecialchars($row['source_name']); ?></td>
                            <td><?php echo $row['record_date']; ?></td>
                            <td><?php echo number_format($row['energy_generated_kwh'], 2); ?></td>
                            <td><?php echo number_format($row['operating_hours'], 2); ?></td>
                            <td><?php echo number_format((float)$row['efficiency_percent'], 2); ?></td>
                            <td><?php echo number_format((float)$row['carbon_offset_kg'], 2); ?></td>
                            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                            <td>
                                <a href="edit_energy.php?id=<?php echo $row['record_id']; ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-edit"></i> Edit</a>
                                <a href="delete_energy.php?id=<?php echo $row['record_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?');"><i class="fa-solid fa-trash"></i> Delete</a>
                            </td>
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