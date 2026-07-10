<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../authentication/login.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT * FROM energy_records WHERE record_id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$record = mysqli_fetch_assoc($result);

if (!$record) {
    die('Record not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $source_id = (int) $_POST['source_id'];
    $record_date = $_POST['record_date'];
    $energy_generated_kwh = (float) $_POST['energy_generated_kwh'];
    $operating_hours = (float) $_POST['operating_hours'];
    $efficiency_percent = (float) $_POST['efficiency_percent'];
    $carbon_offset_kg = (float) $_POST['carbon_offset_kg'];
    $notes = trim($_POST['notes']);

    $update = mysqli_prepare($conn, 'UPDATE energy_records SET source_id = ?, record_date = ?, energy_generated_kwh = ?, operating_hours = ?, efficiency_percent = ?, carbon_offset_kg = ?, notes = ? WHERE record_id = ?');
    mysqli_stmt_bind_param($update, 'isddddsi', $source_id, $record_date, $energy_generated_kwh, $operating_hours, $efficiency_percent, $carbon_offset_kg, $notes, $id);
    mysqli_stmt_execute($update);
    
    header('Location: view_energy.php');
    exit;
}

$sources = mysqli_query($conn, 'SELECT source_id, source_name FROM energy_sources ORDER BY source_name');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Energy Record</title>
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
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="mb-4"><i class="fa-solid fa-edit"></i> Edit Energy Record</h2>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Energy Source</label>
                        <select name="source_id" class="form-select" required>
                            <?php while ($source = mysqli_fetch_assoc($sources)): ?>
                                <option value="<?php echo $source['source_id']; ?>" <?php echo $source['source_id'] == $record['source_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($source['source_name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Record Date</label>
                        <input type="date" name="record_date" class="form-control" value="<?php echo $record['record_date']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Energy Generated (kWh)</label>
                        <input type="number" step="0.01" name="energy_generated_kwh" class="form-control" value="<?php echo $record['energy_generated_kwh']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Operating Hours</label>
                        <input type="number" step="0.01" name="operating_hours" class="form-control" value="<?php echo $record['operating_hours']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Efficiency (%)</label>
                        <input type="number" step="0.01" name="efficiency_percent" class="form-control" value="<?php echo $record['efficiency_percent']; ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Carbon Offset (kg)</label>
                        <input type="number" step="0.01" name="carbon_offset_kg" class="form-control" value="<?php echo $record['carbon_offset_kg']; ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="4"><?php echo htmlspecialchars($record['notes']); ?></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-4"><i class="fa-solid fa-save"></i> Update Record</button>
                <a href="view_energy.php" class="btn btn-secondary mt-4"><i class="fa-solid fa-arrow-left"></i> Back</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>