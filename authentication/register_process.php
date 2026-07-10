<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}

$full_name = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if ($full_name === '' || $email === '' || $password === '' || $confirm_password === '') {
    $_SESSION['error'] = 'All required fields must be filled.';
    header('Location: register.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Invalid email address.';
    header('Location: register.php');
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['error'] = 'Password must be at least 8 characters.';
    header('Location: register.php');
    exit;
}

if ($password !== $confirm_password) {
    $_SESSION['error'] = 'Passwords do not match.';
    header('Location: register.php');
    exit;
}

$checkStmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE email = ?');
mysqli_stmt_bind_param($checkStmt, 's', $email);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);

if (mysqli_stmt_num_rows($checkStmt) > 0) {
    $_SESSION['error'] = 'Email already registered.';
    header('Location: register.php');
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$role = 'viewer';

$stmt = mysqli_prepare($conn, 'INSERT INTO users (full_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sssss', $full_name, $email, $phone, $password_hash, $role);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = 'Registration successful. Please login.';
    header('Location: login.php');
    exit;
}

$_SESSION['error'] = 'Registration failed.';
header('Location: register.php');
exit;
?>