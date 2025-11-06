<?php
session_start();

$adminUser = "admin";
$adminPass = "admin123";

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === $adminUser && $password === $adminPass) {
    $_SESSION['loggedin'] = true;
    header("Location: maintenance.php");
    exit;
} else {
    echo "<h2>Unauthorized Access</h2>";
    echo "<p>Incorrect username or password.</p>";
    echo "<a href='maintenance_login.html'>Back to Login</a>";
}
?>
