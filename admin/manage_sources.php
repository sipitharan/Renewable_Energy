<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../authentication/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $source_name = trim($_POST['source_name'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $capacity_kw = (float) ($_POST['capacity_kw'] ?? 0);
    $status = $_POST['status'] ?? 'active';
    $description = trim($_POST['description'] ?? '');

    if ($source_name !== '' && $location !== '') {
        $stmt = mysqli_prepare($conn, "INSERT INTO energy_sources (source_name, location, capacity_kw, status, description) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssdss", $source_name, $location, $capacity_kw, $status, $description);
        mysqli_stmt_execute($stmt);
    }
    header('Location: manage_sources.php');
    exit;
}

if (isset($_GET['delete'])) {
    $delete_id = (int) $_GET['delete'];
    $stmt = mysqli_prepare($conn, "DELETE FROM energy_sources WHERE source_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $delete_id);
    mysqli_stmt_execute($stmt);
    header('Location: manage_sources.php');
    exit;
}

$sources = mysqli_query($conn, "SELECT * FROM energy_sources ORDER BY source_name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Sources</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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
            <h2 class="mb-4">Manage Energy Sources</h2>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Add Source</h5>
                    <form method="POST" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="source_name" class="form-control" placeholder="Source Name" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="location" class="form-control" placeholder="Location" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" step="0.01" name="capacity_kw" class="form-control" placeholder="Capacity kW">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <textarea name="description" class="form-control" rows="3" placeholder="Description"></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">Save Source</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Location</th>
                                <th>Capacity kW</th>
                                <th>Status</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = mysqli_fetch_assoc($sources)): ?>
                            <tr>
                                <td><?php echo $row['source_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['source_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td><?php echo number_format($row['capacity_kw'], 2); ?></td>
                                <td><?php echo htmlspecialchars($row['status']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td>
                                    <a href="?delete=<?php echo $row['source_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this source?');">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>