<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$con = mysqli_connect("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch user data from session or database
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM user WHERE user_id = ?";
$stmt = $con->prepare($query);  // Fixed `$conn` to `$con`
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle form submission for updating profile details
    $username = $_POST['user_name'];
    $email = $_POST['email'];
    $bio = $_POST['bio'];

    // Check if a new profile image is uploaded
    if (isset($_FILES['user_img']) && $_FILES['user_img']['error'] === 0) {
        $profile_image = $_FILES['user_image'];
        $image_path = 'uploads/' . basename($profile_image['name']);
        move_uploaded_file($profile_image['tmp_name'], $image_path);
    } else {
        $image_path = $user_data['avatar']; // Keep existing avatar if no new one is uploaded
    }

    // Update user profile in the database
    $update_query = "UPDATE user SET user_name = ?, email = ?, bio = ?, avatar = ? WHERE user_id = ?";
    $update_stmt = $con->prepare($update_query); // Fixed `$conn` to `$con`
    $update_stmt->bind_param("ssssi", $username, $email, $bio, $image_path, $user_id);
    $update_stmt->execute();

    // Refresh session data after profile update
    $_SESSION['user_name'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['bio'] = $bio;
    $_SESSION['avatar'] = $image_path;

    header("Location: profile.php"); // Redirect back to profile page
    exit();
}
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
<body>
    <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second</span> Market</h3>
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
                <li><a href="ed.php" class="active">Edit Profile</a></li>
                <li><a href="sell.php">Sell Product</a></li>
                <li><a href="history.php">Post History</a></li>
                <li><a href="login.php">Logout</a></li>
            </ul>
        </div>

        <div class="content-section">
            <div class="form-container">
                <h2>Edit Profile</h2>
                <form id="editProfileForm" method="POST" action="editProfile.php" enctype="multipart/form-data">
                    <div class="profile-image-container">
                        <img src="<?php echo 'uploads/' . htmlspecialchars($image_path); ?>" alt="Profile Image" id="profileImage">
                        <br>
                        <input type="file" name="profileImage" id="profileImageInput" onchange="updateProfileImage()" />
                        <label class="file-upload-container" for="profileImageInput">Choose Profile Image</label>
                    </div>

                    <input type="text" name="username" id="username" placeholder="Enter your name" value="<?php echo htmlspecialchars($user_data['user_name']); ?>" required />
                    <input type="email" name="email" id="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($user_data['email']); ?>" required />
                    <textarea name="bio" id="bio" placeholder="Enter your bio" rows="4"><?php echo htmlspecialchars($user_data['bio']); ?></textarea>

                    <div class="form-buttons">
                        <button type="submit">Save Changes</button>
                        <button type="reset">Cancel</button>
                    </div>
                </form>
            </div>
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
