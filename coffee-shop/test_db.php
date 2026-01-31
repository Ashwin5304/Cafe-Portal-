<?php
include "db/config.php";
$result = mysqli_query($conn, "SHOW COLUMNS FROM orders");
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . "\n";
}
echo "--- DATA SAMPLE ---\n";
$res2 = mysqli_query($conn, "SELECT created_at FROM orders LIMIT 5");
while ($row = mysqli_fetch_assoc($res2)) {
    echo $row['created_at'] . "\n";
}
?>
