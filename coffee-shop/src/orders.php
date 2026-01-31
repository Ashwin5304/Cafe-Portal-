<?php
session_start();
include "../db/config.php";

// Public Access: No Redirect
$user_id = $_SESSION['user_id'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy Cup Cafe | My Orders</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=8.0">
</head>
<body>

<!-- DYNAMIC ISLAND HEADER -->
<header class="header">
    <a href="index.html" class="logo">
        <img src="../images/logo.png" alt="logo">
    </a>

    <nav class="navbar">
        <a href="index.html">Home</a>
        <a href="menu.php">Menu</a>
        <a href="contact.html">Contact</a>
        <a href="orders.php">My Orders</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="../logout.php" class="btn-logout">Logout</a>
        <?php else: ?>
            <a href="../login.php" class="btn-logout" style="background: var(--main-color); color: #fff;">Login</a>
        <?php endif; ?>
    </nav>
    
    <div class="icons">
        <div class="fas fa-search" id="search-btn"></div>
        <a href="cart.php" class="fas fa-shopping-cart"></a>
        <div class="fas fa-bars" id="menu-btn"></div>
    </div>

    <div class="search-form">
        <input type="search" id="search-box" placeholder="search here...">
        <label for="search-box" class="fas fa-search"></label>
    </div>
</header>

<!-- ORDERS SECTION -->
<section class="orders" id="orders">
    <h1 class="heading"> My <span>Orders</span> </h1>

    <div class="orders-grid">
        <?php
        if (!$user_id) {
            echo "<div class='empty-orders'>
                    <i class='fas fa-user-lock' style='font-size: 5rem; color: var(--main-color); margin-bottom: 2rem;'></i>
                    <h3>Login Required</h3>
                    <p>Please log in to view your order history.</p>
                    <a href='../login.php' class='btn'>Login Now</a>
                  </div>";
        } else {
            $sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY id DESC";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) == 0) {
                echo "<div class='empty-orders'>
                        <i class='fas fa-mug-hot'></i>
                        <h3>No orders yet!</h3>
                        <p>Time for some coffee?</p>
                        <a href='menu.php' class='btn'>Order Now</a>
                      </div>";
            } else {
                while ($order = mysqli_fetch_assoc($result)) {
                    $itemsSql = "SELECT item_name, price FROM order_items WHERE order_id=".$order['id'];
                    $itemsRes = mysqli_query($conn, $itemsSql);
                    
                    // Status Logic
                    $status = $order['status'];
                    $badgeClass = 'badge-pending';
                    $icon = 'fa-clock';
                    
                    if ($status === 'accepted') {
                        $badgeClass = 'badge-success';
                        $icon = 'fa-check-circle';
                    } elseif ($status === 'rejected') {
                        $badgeClass = 'badge-danger';
                        $icon = 'fa-times-circle';
                    } elseif ($status === 'waiting') {
                        $badgeClass = 'badge-waiting';
                        $icon = 'fa-hourglass-half';
                    }
                ?>
                <div class="order-card">
                    <div class="order-header">
                        <div>
                            <h3>Order #<?= $order['id'] ?></h3>
                            <span class="date"><?= date('M d, Y • h:i A', strtotime($order['created_at'])) ?></span>
                        </div>
                        <div class="status-badge <?= $badgeClass ?>">
                            <i class="fas <?= $icon ?>"></i> <?= ucfirst($status) ?>
                        </div>
                    </div>

                    <div class="order-body">
                        <h4>Items Ordered:</h4>
                        <ul class="item-list">
                            <?php while ($item = mysqli_fetch_assoc($itemsRes)) { ?>
                            <li>
                                <span><?= $item['item_name'] ?></span>
                                <span class="item-price">₹<?= $item['price'] ?></span>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>

                    <div class="order-footer">
                        <span>Total Amount</span>
                        <span class="total-price">₹<?= $order['total_price'] ?></span>
                    </div>
                </div>
                <?php 
                } // End While
            } // End Else (Rows > 0)
        } // End Else (User Logged In)
        ?>
    </div>
</section>

<section class="footer">
    <div class="share">
        <a href="#" class="fab fa-facebook-f"></a>
        <a href="#" class="fab fa-twitter"></a>
        <a href="#" class="fab fa-instagram"></a>
    </div>
    <div class="credit">created by <span>Cozy Cup Team</span> | all rights reserved</div>
</section>

<script src="js/script.js"></script>

</body>
</html>
