<?php 
// Start the session
session_start();

// Database connection details
$servername = "localhost";
$username = "root";
$password = "Thet123_";
$dbname = "Used_Product_MarketPlace";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve all products from the database
$sql = "SELECT * FROM post_product"; 
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second Market - Product Listing</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="home.css">
    <script src="https://kit.fontawesome.com/dad03e859c.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spartan:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Your custom styles here (as per your previous example) */
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        h2 {
            margin-top: 20px;
        }
        .product-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .product-card {
            width: 250px;
            border: 2px solid #ddd;
            padding: 15px;
            text-align: center;
            border-radius: 10px;
            background-color: #f9f9f9;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .product-card img {
            width: 100%;
            height: auto;
            border-radius: 5px;
        }
        .product-name {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
        }
        .product-price {
            color: #007bff;
            font-size: 16px;
            margin-bottom: 10px;
        }
        .view-btn {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .view-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<!-- Header Section -->
<section id="header">
    <div class="logo">
        <img src="logo.jpg" alt="Logo">
        <h3><span>Second </span>Market</h3>
    </div>
    <div>
        <ul id="navbar">
            <li><a href="home.php" class="active"><i class="fas fa-home fa-2x"></i> Home</a></li>
       
            <li><a href="vp.php" id="profile-link"><i class="fas fa-user fa-2x"></i> Profile</a></li>
            <li><a href="about.php" id="about-link"><i class="fas fa-info-circle fa-2x"></i> About</a></li>
            <li><a href="login.php"><i class="fas fa-sign-in-alt fa-2x"></i> Logout</a></li>
        </ul>
    </div>
</section>

<!-- Hero Section -->
<section id="hero">
    <h4>Able to Buy</h4>
    <h2>Second Products</h2>
    <h1>Cheaply</h1>
    <h3>The road to a more affordable price by reducing</h3>
    <h1>Shop Now</h1>
</section>

<!-- Feature Section -->
<section id="feature" class="section-p1">
    <div class="fe-box">
        <img src="https://i.postimg.cc/PrN2Y6Cv/f1.png" alt="">
        <h6>Easy Shopping</h6>
    </div>
    <div class="fe-box">
        <img src="https://i.postimg.cc/qvycxW4q/f2.png" alt="">
        <h6>Online Order</h6>
    </div>
    <div class="fe-box">
        <img src="https://i.postimg.cc/1Rdphyz4/f3.png" alt="">
        <h6>Save Money</h6>
    </div>
    <div class="fe-box">
        <img src="https://i.postimg.cc/GpYc2JFZ/f4.png" alt="">
        <h6>Happy Purchase</h6>
    </div>
    <div class="fe-box">
        <img src="https://i.postimg.cc/4yFCwmv6/f5.png" alt="">
        <h6>Happy Sell</h6>
    </div>
    <div class="fe-box">
        <img src="https://i.postimg.cc/gJN1knTC/f6.png" alt="">
        <h6>F24/7 Support</h6>
    </div>
</section>

<!-- Product Listing Section -->
<h2>Our Products</h2>
<div class="product-container">
    <?php
    // Check if any products are retrieved
    if ($result->num_rows > 0) {
        // Output each product as a card
        while ($row = $result->fetch_assoc()) {
            echo "<div class='product-card'>
                    <img src='{$row['product_img']}' alt='Product Image'>
                    <div class='product-name'>{$row['product_name']}</div>
                    <div class='product-price'>Price: {$row['product_price']} MMK</div>
                    <a href='shop.php?post_id={$row['post_id']}' class='view-btn'>View Detail</a>
                  </div>";
        }
    } else {
        echo "<p>No products available at the moment.</p>";
    }
    ?>
</div>

<!-- Footer Section -->
<footer class="section-p1">
    <div class="col">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second </span>Market</h3>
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

    <div class="coypright">
        <p>© 2025 Computer Students Own Creation</p>
    </div>
</footer>

<script></script>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>