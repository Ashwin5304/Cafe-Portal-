<?php
session_start();
include "../db/config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn,
    "SELECT * FROM orders 
     WHERE user_id=$user_id 
     ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">

<h3>🧾 My Orders</h3>

<table class="table table-bordered">
<thead>
<tr>
  <th>Order ID</th>
  <th>Total</th>
  <th>Status</th>
  <th>Token</th>
</tr>
</thead>

<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
  <td>#<?= $row['id'] ?></td>
  <td>₹<?= $row['total_price'] ?></td>
  <td>
    <?php
      if ($row['status'] === 'pending') echo "⏳ Pending";
      elseif ($row['status'] === 'accepted') echo "✅ Accepted";
      else echo "❌ Rejected";
    ?>
  </td>
  <td>
    <?= $row['token_number'] ? "🎟 ".$row['token_number'] : "-" ?>
  </td>
</tr>
<?php } ?>
</tbody>

</table>

<a href="dashboard.php" class="btn btn-secondary">⬅ Back</a>

</div>
</body>
</html>
