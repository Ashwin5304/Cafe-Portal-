<?php
session_start();
include("../db/config.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$cart = json_decode($_POST['cart'], true);

// 1️⃣ Create order
$total = 0;
foreach ($cart as $item) {
    preg_match('/₹(\d+)/', $item, $m);
    $total += (int)$m[1];
}

mysqli_query($conn, "INSERT INTO orders (user_id, total_price) VALUES ($user_id, $total)");
$order_id = mysqli_insert_id($conn);

// 2️⃣ Insert items
foreach ($cart as $item) {
    preg_match('/₹(\d+)/', $item, $m);
    $price = (int)$m[1];
    mysqli_query($conn, "INSERT INTO order_items (order_id, item_name, price)
                          VALUES ($order_id, '$item', $price)");
}

echo "success";
?>
