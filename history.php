<?php
// Database connection
session_start();
$user_id = $_SESSION['user_id'];

$host = "localhost";
$username = "root";
$password = "Thet123_";
$database = "Used_Product_MarketPlace";  // database name ကို users ထားတာမှန်ပေါ့

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle Delete Post (when delete button clicked)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_post'])) {
    $p_id = $_POST['p_id'];

    $sql_delete = "DELETE FROM post_product WHERE post_id = $p_id";

    if (mysqli_query($conn, $sql_delete)) {
        echo "<script>alert('Post deleted successfully.');</script>";
    } else {
        echo "<script>alert('Error deleting post.');</script>";
    }
}

// Select post data from product table
$sql = "SELECT * FROM post_product WHERE user_id = $user_id ORDER BY post_id DESC";
$result = mysqli_query($conn, $sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="x-icon" href="https://images.app.goo.gl/GFXWwNuyNqTcKkSU7">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="ed.css">
    <script src="https://kit.fontawesome.com/dad03e859c.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Spartan:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<style>
        body {
            font-family: Arial, sans-serif;
        }
        .post-container {
            display: flex;
            border: 1px solid #ccc;
            margin-bottom: 10px;
            padding: 10px;
            width: 80%;
            background-color:rgb(75, 233, 233);
        }
        .product-image {
            width: 350px;
            height: 350px;
            background-color: #eee;
            margin-right: 20px;
        }
        .post-details {
            flex: 1;
        }
        .post-details p{
            font-size:0.6cm;
        }
        .delete-btn {
        
            width: 2cm;
            height: 1.5cm;
            border-radius: 0.5cm;
            margin-top: 10px;
            background-color: red;
            color: white;
            padding: 5px 10px;
            cursor: pointer;
            border: none;
        }
    </style>
<body>
    <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second</span> Hand</h3>
        </div>
        <div>
            <ul id="navbar">
                <li><a href="home.php"><i class="fas fa-home fa-2x"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle fa-2x"></i> About</a></li>
                <li><a href="vp.php"><i class="fas fa-user fa-2x"></i> Profile</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt fa-2x"></i> Logout</a></li>
            </ul>
        </div>
    </section>

    <main>
        <div class="left-sidebar">
            <h3>Options</h3>
            <ul>
                <li><a href="vp.php">View Profile</a></li>
                <li><a href="ed.php">Edit Profile</a></li>
                <li><a href="sell.php">Sell Product</a></li>
                <li><a href="sell.php" class="active">Post History</a></li>
                <li><a href="login.php">Logout</a></li>
            </ul>
        </div>

        <div class="content-section">
        <center><h1>Post History</h1></center>

<?php
// Loop through posts
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="post-container">
            <div class="product-image">
                <img src="<?php echo $row['product_img']; ?>" alt="Product Image" width="100%" height="100%">
            </div>
            <div class="post-details">
                <p><strong>Product ID:</strong> <?php echo $row['post_id']; ?></p>
                <p><strong>Product Name:</strong> <?php echo $row['product_name']; ?></p>
                <p><strong>Description:</strong> <?php echo $row['description']; ?></p>
                <p><strong>Price:</strong> <?php echo $row['product_price']; ?> MMK</p>
                <p><strong>Phone Number:</strong> <?php echo $row['phone_number']; ?></p>

                <!-- Delete Button -->
                <form method="POST" action="">
                    <input type="hidden" name="p_id" value="<?php echo $row['post_id']; ?>">
                    <button type="submit" name="delete_post" class="delete-btn" >Delete</button>
                </form>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p>No posts found.</p>";
}

// Close connection
mysqli_close($conn);
?>
        </div>
    </main>

    <footer class="section-p1">
        <div class="col">
            <div class="logo">
                <img src="logo.jpg" alt="Logo">
                <h4><span>Second</span> Hand</h4>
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
</body>
</html>
