<?php
$conn = mysqli_connect("localhost", "root", "", "renewable_energy");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>