<?php
session_start();
include "../db/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

/* HANDLE ACCEPT / REJECT */
if (isset($_GET['id']) && isset($_GET['status'])) {

    $order_id = (int)$_GET['id'];
    $status   = $_GET['status'];

    if ($status === 'accepted') {
        $token = $order_id; // Simple token generation
        mysqli_query($conn, "UPDATE orders SET status='accepted', token_number=$token WHERE id=$order_id");
    } elseif ($status === 'rejected') {
        mysqli_query($conn, "UPDATE orders SET status='rejected' WHERE id=$order_id");
    } elseif ($status === 'waiting') {
        mysqli_query($conn, "UPDATE orders SET status='waiting' WHERE id=$order_id");
    }

    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy Cup | Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../src/css/style.css?v=8.0">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            padding-top: 2rem; /* Override standard padding for admin */
            background: #010103;
            min-height: 100vh;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 2rem 7%;
            background: rgba(10, 10, 10, 0.95);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .admin-header h1 {
            font-size: 3rem;
            color: #fff;
        }
        .admin-header h1 span {
            color: #d3ad7f;
        }
        .chart-section {
            padding: 2rem 7%;
            margin-bottom: 2rem;
        }
        .chart-container {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 2rem;
            width: 100%;
            height: 400px;
        }
        .admin-nav-link {
            color: #fff;
            margin: 0 1.5rem;
            font-size: 1.8rem;
            text-decoration: none;
            transition: 0.3s;
            text-transform: capitalize;
        }
        .admin-nav-link:hover {
            color: #d3ad7f;
            border-bottom: 2px solid #d3ad7f;
            padding-bottom: 0.5rem;
        }
    </style>
</head>
<body>

<div class="admin-header">
    <a href="#" class="logo" style="text-decoration:none;">
        <h1>Admin <span>Dashboard</span></h1>
    </a>
    
    <nav class="navbar" style="background: none;">
        <a href="#analytics" class="admin-nav-link">Analytics</a>
        <a href="#orders" class="admin-nav-link">Orders</a>
    </nav>

    <a href="../logout.php" class="btn-logout">Logout</a>
</div>


<?php
// --- FETCH ORDERS (For Table) ---
$sqlOrders = "SELECT o.id, o.total_price, o.status, o.token_number, o.created_at, u.name 
              FROM orders o JOIN users u ON o.user_id = u.id 
              ORDER BY o.id DESC";
$resultOrders = mysqli_query($conn, $sqlOrders);

// --- FETCH TOP CUSTOMERS (For Bar Chart) ---
$chartSql = "SELECT u.name, SUM(o.total_price) as total_spent 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             GROUP BY o.user_id 
             ORDER BY total_spent DESC 
             LIMIT 10";
$chartRes = mysqli_query($conn, $chartSql);
$names = [];
$totals = [];
while($row = mysqli_fetch_assoc($chartRes)) {
    $names[] = $row['name'];
    $totals[] = $row['total_spent'];
}

// --- FETCH DAILY SAMPLES (For Line Chart) ---
$dateSql = "SELECT DATE(created_at) as order_date, SUM(total_price) as total_sales 
            FROM orders 
            GROUP BY DATE(created_at) 
            ORDER BY order_date ASC 
            LIMIT 7";
$dateRes = mysqli_query($conn, $dateSql);
$dates = [];
$sales = [];
while($row = mysqli_fetch_assoc($dateRes)) {
    $dates[] = date('M d', strtotime($row['order_date']));
    $sales[] = $row['total_sales'];
}
?>

<!-- ORDERS SECTION (Moved Up) -->
<section class="orders" id="orders" style="padding-top: 4rem;">
    <h2 class="heading" style="font-size: 3rem; margin-bottom: 2rem;">Recent <span>Orders</span></h2>

    <div class="orders-container">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th style="width: 30%;">Items</th>
                    <th>Status</th>
                    <th>Token</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($resultOrders) == 0) {
                    echo "<tr><td colspan='8' style='text-align:center; padding: 2rem; color: #fff; font-size: 1.6rem;'>No orders yet</td></tr>";
                }

                while ($order = mysqli_fetch_assoc($resultOrders)) {
                    $itemsSql = "SELECT item_name, price FROM order_items WHERE order_id=".$order['id'];
                    $itemsRes = mysqli_query($conn, $itemsSql);
                    $itemsList = "";
                    while ($item = mysqli_fetch_assoc($itemsRes)) {
                        $itemsList .= "<div>" .$item['item_name']. "</div>";
                    }
                    
                    // Status Badge Logic
                    $status = $order['status'];
                    $badgeClass = 'badge-pending';
                    if ($status === 'accepted') $badgeClass = 'badge-success';
                    if ($status === 'rejected') $badgeClass = 'badge-danger';
                    if ($status === 'waiting') $badgeClass = 'badge-waiting';
                ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['name']) ?></td>
                    <td style="color: #fff;"><?= date('M d, h:i A', strtotime($order['created_at'])) ?></td>
                    <td class="price">₹<?= $order['total_price'] ?></td>
                    <td style="text-align: left; padding-left: 2rem;"><?= $itemsList ?></td>
                    <td>
                        <span class="status-badge <?= $badgeClass ?>"><?= ucfirst($status) ?></span>
                    </td>
                    <td><?= $order['token_number'] ?? "-" ?></td>
                    <td>
                        <?php if ($order['status'] === 'pending' || $order['status'] === 'waiting') { ?>
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="dashboard.php?id=<?= $order['id'] ?>&status=accepted" class="btn" style="padding: 0.5rem 1rem; font-size: 1.2rem; margin:0; background: #28a745;">Accept</a>
                                <a href="dashboard.php?id=<?= $order['id'] ?>&status=rejected" class="btn" style="padding: 0.5rem 1rem; font-size: 1.2rem; margin:0; background: #dc3545;">Reject</a>
                            </div>
                        <?php } else { ?>
                            <span style="color: #777; font-size: 1.4rem;">Completed</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</section>

<!-- ANALYTICS CHARTS (Moved Down) -->
<section class="chart-section" id="analytics">
    <h2 class="heading" style="font-size: 2.5rem; margin-bottom: 2rem; text-align: left;">Store <span>Analytics</span></h2>
    
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <!-- Top Customers -->
        <div>
            <h3 style="color:#d3ad7f; font-size: 2rem; margin-bottom: 1rem; text-align: center;">Top Customers</h3>
            <div class="chart-container">
                <canvas id="customerChart"></canvas>
            </div>
        </div>
        
        <!-- Daily Sales (New) -->
        <div>
            <h3 style="color:#d3ad7f; font-size: 2rem; margin-bottom: 1rem; text-align: center;">Daily Sales</h3>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</section>

<script>
    // --- TOP CUSTOMERS BAR CHART ---
    const ctx = document.getElementById('customerChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($names) ?>,
            datasets: [{
                label: 'Total Spent (₹)',
                data: <?= json_encode($totals) ?>,
                backgroundColor: 'rgba(211, 173, 127, 0.6)',
                borderColor: 'rgba(211, 173, 127, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                x: { ticks: { color: '#fff' }, grid: { display: false } }
            },
            plugins: { legend: { labels: { color: '#fff' } } }
        }
    });

    // --- DAILY SALES BAR CHART (Switched from Line for better single-day visibility) ---
    const ctx2 = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar', // Changed from line to bar
        data: {
            labels: <?= json_encode($dates) ?>,
            datasets: [{
                label: 'Revenue (₹)',
                data: <?= json_encode($sales) ?>,
                backgroundColor: 'rgba(40, 167, 69, 0.6)', // Solid color
                borderColor: '#28a745',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                x: { ticks: { color: '#fff' }, grid: { display: false } }
            },
            plugins: { legend: { labels: { color: '#fff' } } }
        }
    });
</script>

</body>
</html>
