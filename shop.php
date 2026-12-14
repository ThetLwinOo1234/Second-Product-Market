<?php  
// Start session
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "Thet123_";
$dbname = "Used_Product_MarketPlace";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve product details if post_id is passed
$product = null;
if (isset($_GET['post_id'])) {
    $product_id = intval($_GET['post_id']);
    $stmt = $conn->prepare("SELECT * FROM post_product WHERE post_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        echo "<p>Product not found.</p>";
        exit;
    }
    $stmt->close();
}

// Retrieve all products
$sql_products = "SELECT * FROM post_product";
$result_products = $conn->query($sql_products);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second Mart</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="shop.css">
</head>
<body>
    <!-- Header -->
    <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second </span>Market</h3>
        </div>
        <ul id="navbar">
            <li><a href="home.php"><i class="fas fa-home fa-2x"></i> Home</a></li>
            <li><a href="shop.php" class="active"><i class="fas fa-store fa-2x"></i> Shop</a></li>
            <li><a href="vp.php"><i class="fas fa-user fa-2x"></i> Profile</a></li>
            <li><a href="about.php"><i class="fas fa-info-circle fa-2x"></i> About</a></li>
            <li><a href="login.php"><i class="fas fa-sign-in-alt fa-2x"></i> Logout</a></li>
        </ul>
    </section>

    <!-- Product Details Section -->
    <?php if ($product): ?>
        <section id="prodetails">
            <div class="single-pro-image">
                <img src="<?php echo htmlspecialchars($product['product_img']); ?>" alt="Product Image" style="width: 500px; height:450px">

            </div>
            <div class="single-pro-details">
                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>
                <h2>Price: <?php echo number_format($product['product_price'], 2); ?> MMK</h2>
                <h2>Contact Phone: <?php echo htmlspecialchars($product['phone_number']); ?></h2>
                <h2>Product Details</h2>
                <p><?php echo htmlspecialchars($product['description']); ?></p>
            </div>
        </section>
    <?php else: ?>
        <h2>Our Products</h2>
        <div class="product-container">
            <?php while ($row = $result_products->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="uploads/<?php echo htmlspecialchars($row['product_img']); ?>" alt="Product Image">
                    <div class="product-name"><?php echo htmlspecialchars($row['product_name']); ?></div>
                    <div class="product-price">Price: <?php echo number_format($row['product_price'], 2); ?> MMK</div>
                    <a href="shop.php?post_id=<?php echo $row['post_id']; ?>" class="view-btn">View Detail</a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="section-p1">
        <div class="col">
            <div class="logo">
                <img src="logo.jpg" alt="Logo">
                <h4><span>Second </span>Market</h4>
            </div>
            <h4>Contact</h4>
            <p><strong>Address:</strong> No15, KanPhyar Road, Myeik</p>
            <p><strong>Phone:</strong> +95 6847 19860, +95 7580 89479</p>
            <p><strong>Hours:</strong> 9:00AM - 4:00PM, Mon - Sat</p>
            <div class="follow">
                <h4>Follow Us</h4>
                <div class="icon">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-youtube"></i>
                    <i class="fab fa-pinterest-p"></i>
                </div>
            </div>
        </div>
        <div class="sec">   
            <div class="col">
                <h4>About</h4>
                <a href="#">About Us</a>
                <a href="#">Delivery Information</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms and Condition</a>
                <a href="#">Contact Us</a>
            </div>
            <div class="col">
                <h4>My Account</h4>
                <a href="#">Sign In</a>
                <a href="#">View Cart</a>
                <a href="#">My Account</a>
                <a href="#">My Wishlist</a>
                <a href="#">Track my Order</a>
                <a href="#">Help</a>
            </div>
            <div class="col install">
                <h4>Install App</h4>
                <p>From App Store or Google Play</p>
                <p>Secured Payment Gateways</p>
                <img src="pay.jpg" alt="">
            </div>
        </div>
        <div class="copyright">
            <p>© 2025 Computer Students Own Creation</p>
        </div>
    </footer>

    <script src="home.js"></script>
</body>
</html>
<?php
$conn->close();
?>
