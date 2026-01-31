<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Client Dashboard</title>
</head>
<body>

<h1>Welcome Client ☕</h1>
<p>Client dashboard loaded successfully.</p>

<a href="../logout.php">Logout</a>

</body>
</html>
