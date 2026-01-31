<?php
session_start();
// Auto-login check (optional, matching other pages)
if (!isset($_SESSION['user_id'])) {
    // Ideally redirect to login, but for now we let them view
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy Cup Cafe | My Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=8.0">
    <style>
        .cart-page {
            margin-top: 12rem;
            min-height: 60vh;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(10,10,10,0.8);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        .cart-table th, .cart-table td {
            padding: 1.5rem;
            text-align: left;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            font-size: 1.6rem;
        }
        .cart-table th {
            background: var(--main-color);
            color: #000;
            text-transform: uppercase;
        }
        .cart-table img {
            height: 8rem;
            width: 8rem;
            object-fit: cover;
            border-radius: 10px;
        }
        .cart-summ {
            background: rgba(10,10,10,0.8);
            padding: 2rem;
            border-radius: 15px;
            text-align: right;
            border: 1px solid var(--main-color);
        }
        .cart-summ h3 {
            font-size: 2.5rem;
            color: #fff;
            margin-bottom: 1rem;
        }
        .cart-summ h3 span {
            color: var(--main-color);
        }
        .empty-view {
            text-align: center;
            padding: 5rem;
            color: #fff;
        }
        .empty-view i {
            font-size: 8rem;
            color: rgba(255,255,255,0.1);
            margin-bottom: 2rem;
        }
        .empty-view h2 {
            font-size: 3rem;
            margin-bottom: 2rem;
        }
    </style>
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
        <a href="../logout.php" class="btn-logout">Logout</a>
    </nav>
    
    <div class="icons">
        <div class="fas fa-search" id="search-btn"></div>
        <a href="cart.php" class="fas fa-shopping-cart"></a> <!-- DIRECT LINK -->
        <div class="fas fa-bars" id="menu-btn"></div>
    </div>
</header>

<section class="cart-page">
    <h1 class="heading"> My <span>Cart</span> </h1>
    
    <div class="container">
        <!-- Cart Table -->
        <div id="cart-content"></div>
        <!-- Summary / Checkout -->
        <div id="cart-actions"></div>
    </div>
</section>

<!-- FOOTER -->
<section class="footer">
    <div class="share">
        <a href="#" class="fab fa-facebook-f"></a>
        <a href="#" class="fab fa-twitter"></a>
        <a href="#" class="fab fa-instagram"></a>
    </div>
    <div class="credit">created by <span>Cozy Cup Team</span></div>
</section>

<!-- JS Script -->
<script src="js/script.js"></script>
<script>
    // CART LOGIC
    let cart = JSON.parse(localStorage.getItem("cart") || "[]");
    
    renderCartPage();

    function renderCartPage(){
        const content = document.getElementById('cart-content');
        const actions = document.getElementById('cart-actions');
        
        if (cart.length === 0) {
            content.innerHTML = `
                <div class="empty-view">
                    <i class="fas fa-shopping-basket"></i>
                    <h2>Your cart is currently empty</h2>
                    <a href="menu.php" class="btn">Browse Menu</a>
                </div>
            `;
            actions.innerHTML = '';
            return;
        }

        let total = 0;
        let html = `
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        cart.forEach((item, index) => {
            total += parseInt(item.price);
            html += `
                <tr>
                    <td style="display:flex; align-items:center; gap:1.5rem;">
                        <img src="${item.image}" alt="">
                        <div>${item.name}</div>
                    </td>
                    <td>₹${item.price}</td>
                    <td>1</td>
                    <td>
                        <i class="fas fa-trash" style="color:red; cursor:pointer; font-size:2rem;" onclick="removeCartItem(${index})"></i>
                    </td>
                </tr>
            `;
        });
        
        html += `</tbody></table>`;
        content.innerHTML = html;
        
        actions.innerHTML = `
            <div class="cart-summ">
                <h3>Total: <span>₹${total}</span></h3>
                <button onclick="processCheckout()" class="btn">Proceed to Checkout</button>
            </div>
        `;
    }

    function removeCartItem(index){
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCartPage();
    }

    function processCheckout(){
        if(cart.length === 0) return;
        
        fetch("../place_order.php",{
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(cart)
        })
        .then(res => res.text())
        .then(msg => {
            alert(msg);
            localStorage.removeItem("cart");
            cart = [];
            renderCartPage();
            window.location.href = 'orders.php';
        })
        .catch(() => alert("Order failed"));
    }
</script>

</body>
</html>
