<?php
session_start();

// Redirect to login page if the user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// User information from session
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['email'];
$user_img = isset($_SESSION['user_img']) ? $_SESSION['user_img'] : 'default-avatar.jpg'; // Default avatar if not set
$user_bio = isset($_SESSION['bio']) ? $_SESSION['bio'] : ''; // Default bio if not set
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="x-icon" href="https://images.app.goo.gl/GFXWwNuyNqTcKkSU7">
    <title>Second Mart</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
    <link rel="stylesheet" href="vp.css">
    <script src="https://kit.fontawesome.com/dad03e859c.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Spartan:wght@100;200;300;400;500;600;700;800;900;&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Header Section -->
    <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second </span>Hand</h3>
        </div>
        <div>
            <ul id="navbar">
                <li><a href="home.php"><i class="fas fa-home fa-2x"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle fa-2x"></i> About</a></li>
                <li><a href="vp.php" class="active"><i class="fas fa-user fa-2x"></i> Profile</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt fa-2x"></i> Logout</a></li>
            </ul>
        </div>
    </section>

    <!-- Main Content Section -->
    <main>
        <div class="left-sidebar">
            <h3>Options</h3>
            <ul>
                <li><a href="vp.php" class="active">View Profile</a></li>
                <li><a href="ed.php">Edit Profile</a></li>
                <li><a href="sell.php">Sell Product</a></li>
                <li><a href="history.php">Post History</a></li>
                <li><a href="login.php">Logout</a></li>
            </ul>
        </div>

        <!-- Content Section -->
        <div class="content-section">
            <div class="profile-container">
                <!-- Display user avatar -->
                <img src="<?php echo htmlspecialchars($user_img); ?>" alt="Profile Image" class="profile-img">
                <h2>User ID: <?php echo htmlspecialchars($user_id); ?></h2>
                <h2>User Name: <?php echo htmlspecialchars($user_name); ?></h2>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
                <p><strong>Bio:</strong> <?php echo nl2br(htmlspecialchars($user_bio)); ?></p>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="section-p1">
        <div class="col">
            <div class="logo">
                <img src="logo.jpg" alt="Logo">
                <h4><span>Second</span>Hand</h4>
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
                <img src="pay.jpg" alt="Payment Gateways">
            </div>
        </div>
        <div class="coypright">
            <p>© 2025 Computer Students Own Creation</p>
        </div>
    </footer>
</body>
</html>
