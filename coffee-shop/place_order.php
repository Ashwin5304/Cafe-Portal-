<?php
session_start();
include "db/config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    http_response_code(403);
    echo "Unauthorized";
    exit();
}

/* READ RAW JSON */
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !is_array($data) || count($data) === 0) {
    echo "Invalid order data";
    exit();
}

$user_id = $_SESSION['user_id'];
$total = 0;

/* CALCULATE TOTAL */
foreach ($data as $item) {
    if (!isset($item['name'], $item['price'])) {
        echo "Invalid item structure";
        exit();
    }
    $total += (int)$item['price'];
}

/* INSERT ORDER */
mysqli_query(
    $conn,
    "INSERT INTO orders (user_id, total_price, status)
     VALUES ($user_id, $total, 'pending')"
);

$order_id = mysqli_insert_id($conn);

/* INSERT ORDER ITEMS */
foreach ($data as $item) {
    $name  = mysqli_real_escape_string($conn, $item['name']);
    $price = (int)$item['price'];

    mysqli_query(
        $conn,
        "INSERT INTO order_items (order_id, item_name, price)
         VALUES ($order_id, '$name', $price)"
    );
}

echo "Order placed successfully";
