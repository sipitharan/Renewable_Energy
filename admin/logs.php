<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../authentication/login.php');
    exit;
}

$logs = mysqli_query($conn, "SELECT al.*, u.full_name FROM audit_logs al JOIN users u ON al.user_id = u.user_id ORDER BY al.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs</title>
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
            <h2 class="mb-4">Audit Logs</h2>

            <div class="card shadow-sm border-0">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>IP Address</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = mysqli_fetch_assoc($logs)): ?>
                            <tr>
                                <td><?php echo $row['log_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['action']); ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td><?php echo htmlspecialchars($row['ip_address']); ?></td>
                                <td><?php echo $row['created_at']; ?></td>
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