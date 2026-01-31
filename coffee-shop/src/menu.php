<?php
session_start();
// Redirect Removed for Public Access
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozy Cup Cafe | Menu</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom CSS (Cache Busted) -->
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
        <a href="cart.php" class="fas fa-shopping-cart"></a> <!-- DIRECT LINK -->
        <div class="fas fa-bars" id="menu-btn"></div>
    </div>

    <div class="search-form">
        <input type="search" id="search-box" placeholder="search here...">
        <label for="search-box" class="fas fa-search"></label>
    </div>

    <!-- Cart Sidebar REMOVED -->
</header>

<!-- MENU SECTION -->
<section class="menu" id="menu">
    <h1 class="heading"> our <span>menu</span> </h1>

    <!-- Coffee -->
    <h2 class="heading" style="font-size: 3rem; color: var(--main-color); text-transform: capitalize; padding-top: 2rem;">Coffee</h2>
    <div class="box-container">
        <?php
        $coffee = [
            ["Cappuccino", 180, "cap.jpg"],
            ["Latte", 200, "latte.jpg"],
            ["Espresso", 150, "espresso.jpeg"],
            ["Americano", 170, "Americano.jpg"],
            ["Mocha", 220, "mocha.jpg"]
        ];
        foreach($coffee as $key => $c){
        ?>
        <div class="menu-card">
            <div class="image-box">
                <img src="../images/<?php echo $c[2]; ?>" alt="<?php echo $c[0]; ?>">
            </div>
            <div class="content">
                <h3><?php echo $c[0]; ?></h3>
                <div class="price">₹<?php echo $c[1]; ?> <span>₹<?php echo $c[1] + 30; ?></span></div>
                
                <!-- Customization Selection (Hidden by default) -->
                <div class="customization-options" id="sugar-options-<?php echo $key; ?>" style="display:none;">
                    <select class="sugar-select" id="sugar-select-<?php echo $key; ?>">
                        <option value="Normal Sugar">Normal Sugar</option>
                        <option value="No Sugar">No Sugar</option>
                        <option value="Less Sugar">Less Sugar</option>
                        <option value="Medium Sugar">Medium Sugar</option>
                        <option value="Full Sugar">Full Sugar</option>
                    </select>
                    <select class="sugar-select" id="size-select-<?php echo $key; ?>">
                        <option value="Regular">Regular</option>
                        <option value="Medium">Medium</option>
                        <option value="Large">Large</option>
                    </select>
                </div>

                <div class="btn-group">
                    <a onclick="addToCart('<?php echo $c[0]; ?>', <?php echo $c[1]; ?>, '../images/<?php echo $c[2]; ?>', 'sugar-options-<?php echo $key; ?>', 'sugar-select-<?php echo $key; ?>', 'size-select-<?php echo $key; ?>')" class="btn">Add</a>
                    <a onclick="toggleCustomize('sugar-options-<?php echo $key; ?>')" class="btn outline">Customize</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Sandwiches & Burgers -->
    <h2 class="heading" style="font-size: 3rem; color: var(--main-color); text-transform: capitalize; padding-top: 4rem;">Sandwiches & Burgers</h2>
    <div class="box-container">
        <?php
        $snacks = [
            ["Veg Sandwich", 120, "veg_sandwich.jpg"],
            ["Grilled Cheese", 150, "grilled_sandwich.jpg"],
            ["Veg Burger", 160, "veg_burger.jpg"],
            ["Cheese Burger", 180, "cburger.jpg"]
        ];
        foreach($snacks as $s){
        ?>
        <div class="menu-card">
            <div class="image-box">
                <img src="../images/<?php echo $s[2]; ?>" alt="<?php echo $s[0]; ?>">
            </div>
            <div class="content">
                <h3><?php echo $s[0]; ?></h3>
                <div class="price">₹<?php echo $s[1]; ?> <span>₹<?php echo $s[1] + 20; ?></span></div>
                <div class="btn-group" style="grid-template-columns: 1fr;">
                    <a onclick="addToCart('<?php echo $s[0]; ?>', <?php echo $s[1]; ?>, '../images/<?php echo $s[2]; ?>')" class="btn">Add to Cart</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Cakes -->
    <h2 class="heading" style="font-size: 3rem; color: var(--main-color); text-transform: capitalize; padding-top: 4rem;">Cakes & Desserts</h2>
    <div class="box-container">
        <?php
        $cakes = [
            ["Chocolate Cake", 140, "chocolate_cake.jpg"],
            ["Red Velvet Cake", 160, "red_velvet.jpg"],
            ["Cheesecake", 180, "cheesecake.jpg"],
            ["Brownie", 130, "brownie.jpg"]
        ];
        foreach($cakes as $d){
        ?>
        <div class="menu-card">
            <div class="image-box">
                <img src="../images/<?php echo $d[2]; ?>" alt="<?php echo $d[0]; ?>">
            </div>
            <div class="content">
                <h3><?php echo $d[0]; ?></h3>
                <div class="price">₹<?php echo $d[1]; ?> <span>₹<?php echo $d[1] + 25; ?></span></div>
                <div class="btn-group" style="grid-template-columns: 1fr;">
                    <a onclick="addToCart('<?php echo $d[0]; ?>', <?php echo $d[1]; ?>, '../images/<?php echo $d[2]; ?>')" class="btn">Add to Cart</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Indian -->
    <h2 class="heading" style="font-size: 3rem; color: var(--main-color); text-transform: capitalize; padding-top: 4rem;">Indian Specials</h2>
    <div class="box-container">
        <?php
        $indian = [
            ["Samosa", 15, "samosa.jpg"],
            ["Paneer Samosa", 25, "paneer_samosa.jpg"],
            ["Puffs", 25, "puffs.jpg"],
            ["Paneer Puffs", 35, "paneer_puffs.jpg"],
            ["Chai", 10, "chai.jpg"],
            ["Filter Coffee", 20, "filter_coffee.jpg"],
            ["Vada Pav", 20, "vadapav.jpg"],
            ["Dabeli", 25, "dabeli.jpg"],
            ["Misal Pav", 40, "misal_pav.jpg"],
            ["Masala Puri", 40, "masalapuri.jpg"],
            ["Sev Puri", 45, "sevpuri.jpg"],
            ["Pani Puri", 45, "panipuri.jpg"],
            ["Jalebi (5pcs)", 50, "jalebi.jpg"],
            ["Gulab Jamun", 60, "jamun.jpg"]
        ];
        foreach($indian as $i){
        ?>
        <div class="menu-card">
            <div class="image-box">
                <img src="../images/<?php echo $i[2]; ?>" alt="<?php echo $i[0]; ?>">
            </div>
            <div class="content">
                <h3><?php echo $i[0]; ?></h3>
                <div class="price">₹<?php echo $i[1]; ?> <span>₹<?php echo $i[1] + 10; ?></span></div>
                <div class="btn-group" style="grid-template-columns: 1fr;">
                    <a onclick="addToCart('<?php echo $i[0]; ?>', <?php echo $i[1]; ?>, '../images/<?php echo $i[2]; ?>')" class="btn">Add to Cart</a>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>

    <!-- Extras -->
    <h2 class="heading" style="font-size: 3rem; color: var(--main-color); text-transform: capitalize; padding-top: 4rem;">Extras</h2>
    <div class="box-container">
        <!-- Sauce Packet -->
        <div class="menu-card">
            <div class="image-box">
                <img src="../images/sauce.jpg" alt="Sauce Packet" class="packaged-item" onerror="this.src='https://via.placeholder.com/150?text=Sauce'">
            </div>
            <div class="content">
                <h3>Sauce Packet</h3>
                <div class="price">₹5</div>
                <div class="btn-group" style="grid-template-columns: 1fr;">
                    <a onclick="addToCart('Sauce Packet', 5, '../images/sauce.jpg')" class="btn">Add to Cart</a>
                </div>
            </div>
        </div>

        <!-- Water Bottle -->
        <div class="menu-card">
            <div class="image-box">
                <img src="../images/water.jpg" alt="Water Bottle" class="packaged-item" onerror="this.src='https://via.placeholder.com/150?text=Water'">
            </div>
            <div class="content">
                <h3>Water Bottle</h3>
                <div class="price">₹20 <span>₹20</span></div>

                <!-- Customization (Size Only) -->
                <div class="customization-options" id="water-options" style="display:none; margin-bottom:1rem;">
                    <select class="sugar-select" id="water-size" style="width:100%;">
                        <option value="250ml">250ml (Regular)</option>
                        <option value="500ml">500ml (+₹10)</option>
                        <option value="1L">1L (+₹20)</option>
                    </select>
                </div>

                <div class="btn-group">
                    <a onclick="addToCart('Water Bottle', 20, '../images/water.jpg', 'water-options', null, 'water-size')" class="btn">Add</a>
                    <a onclick="toggleCustomize('water-options')" class="btn outline">Select Size</a>
                </div>
            </div>
        </div>
    </div>

</section>

<!-- FOOTER -->
<section class="footer">
    <div class="share">
        <a href="#" class="fab fa-facebook-f"></a>
        <a href="#" class="fab fa-twitter"></a>
        <a href="#" class="fab fa-instagram"></a>
        <a href="#" class="fab fa-linkedin"></a>
        <a href="#" class="fab fa-pinterest"></a>
    </div>
    <div class="links">
        <a href="index.html">home</a>
        <a href="menu.php">menu</a>
        <a href="contact.html">contact</a>
        <a href="orders.php">orders</a>
    </div>
    <div class="credit">created by <span>mr. web designer</span> | all rights reserved</div>
</section>

<!-- Custom JS File Link -->
<script src="js/script.js"></script>

<!-- Cart Logic -->
<script>
let cart = JSON.parse(localStorage.getItem("cart") || "[]");

function toggleCustomize(id){
    const el = document.getElementById(id);
    if(el.style.display === 'none'){
        el.style.display = 'block';
    } else {
        el.style.display = 'none';
    }
}

function addToCart(name, basePrice, image, wrapperId = null, sugarId = null, sizeId = null){
    let finalName = name;
    let finalPrice = basePrice;
    
    // Check if customization wrapper exists
    if(wrapperId){
        const wrapper = document.getElementById(wrapperId);
        
        // Only apply options if the wrapper is VISIBLE (user clicked customize)
        if(wrapper.style.display !== 'none'){
             let options = [];
             
             // Handle Sugar (Optional)
             if(sugarId) {
                 const sugar = document.getElementById(sugarId).value;
                 options.push(sugar);
             }

             // Handle Size (Required if wrapper exists usually, but good to check)
             if(sizeId) {
                 const size = document.getElementById(sizeId).value;
                 options.push(size);
                 
                 // Dynamic Pricing Logic
                 if(size === 'Medium') finalPrice += 30;
                 if(size === 'Large') finalPrice += 60;
                 if(size === '500ml') finalPrice += 10; // Water Bottle
                 if(size === '1L') finalPrice += 20;    // Water Bottle
             }

             if(options.length > 0) {
                 finalName = `${name} (${options.join(', ')})`;
             }
        }
    }

    cart.push({name: finalName, price: finalPrice, image});
    localStorage.setItem("cart", JSON.stringify(cart));
    alert(finalName + " added to cart! Price: ₹" + finalPrice);
}
</script>

</body>
</html>
