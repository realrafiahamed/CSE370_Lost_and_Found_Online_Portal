<?php
session_start();

$adminEmail = "system.admin@bracu.ac.bd";
$adminPassword = "admin101";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email === $adminEmail && $password === $adminPassword) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid credentials'); window.location.href = 'homepage.php.';</script>";
    }
}
?>
