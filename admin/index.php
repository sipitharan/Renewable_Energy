<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../authentication/login.php');
    exit;
}

$userCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'] ?? 0;
$sourceCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM energy_sources"))['total'] ?? 0;
$recordCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM energy_records"))['total'] ?? 0;
$logCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM audit_logs"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: #198754;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 6px;
        }
        .sidebar a:hover { background: rgba(255,255,255,0.15); }
        .card-kpi { border: 0; box-shadow: 0 4px 18px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar p-3">
            <h4 class="mb-4"><i class="fa-solid fa-solar-panel"></i> Admin</h4>
            <a href="index.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="manage_users.php"><i class="fa-solid fa-users"></i> Manage Users</a>
            <a href="manage_sources.php"><i class="fa-solid fa-bolt"></i> Manage Sources</a>
            <a href="logs.php"><i class="fa-solid fa-clock-rotate-left"></i> View Logs</a>
            <a href="analytics.php"><i class="fa-solid fa-chart-line"></i> Analytics</a>
            <a href="../dashboard/dashboard.php"><i class="fa-solid fa-arrow-left"></i> Main Dashboard</a>
            <a href="../authentication/logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>

        <div class="col-md-10 p-4">
            <h2 class="mb-4">Admin Dashboard</h2>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card card-kpi bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Users</h6>
                            <h2><?php echo $userCount; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-kpi bg-success text-white">
                        <div class="card-body">
                            <h6>Energy Sources</h6>
                            <h2><?php echo $sourceCount; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-kpi bg-warning text-dark">
                        <div class="card-body">
                            <h6>Energy Records</h6>
                            <h2><?php echo $recordCount; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-kpi bg-danger text-white">
                        <div class="card-body">
                            <h6>Audit Logs</h6>
                            <h2><?php echo $logCount; ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h5 class="card-title mb-3">Quick Actions</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="manage_users.php" class="btn btn-primary">Manage Users</a>
                        <a href="manage_sources.php" class="btn btn-success">Manage Sources</a>
                        <a href="logs.php" class="btn btn-dark">View Logs</a>
                        <a href="analytics.php" class="btn btn-warning">Analytics</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>