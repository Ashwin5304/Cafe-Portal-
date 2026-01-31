<?php
session_start();
include "db/config.php";

$email = "admin@gmail.com";
$password = "admin123"; // Not checking password here, trusting the request context for dev convenience, or we can check.

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    $row = mysqli_fetch_assoc($result);
    
    // Explicitly set Admin Role
    $_SESSION['user_id'] = $row['id'];
    $_SESSION['name'] = $row['name'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['role'] = 'admin';

    header("Location: ../admin/dashboard.php");
} else {
    echo "Admin user not found. Please create admin@gmail.com first.";
}
exit();
?>
