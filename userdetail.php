<?php
// Database connection
$conn = new mysqli("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];
    $stmt = $conn->prepare("SELECT * FROM user WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Card</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="profile-card">
        <div class="left-panel">
            <img src="<?php echo $user['user_img']; ?>" alt="Profile Picture" class="profile-pic">
            <h2>ID:  <?php echo $user['user_id']; ?></h2>
            <p><?php echo $user['user_name']; ?></p>
        </div>
        <div class="right-panel">
            <h3>Information</h3>
            <p><strong>Email :</strong> <?php echo $user['email']; ?></p>
            <h3>Bio</h3>
            <p></strong><?php echo $user['bio']; ?></p>
            <div class="social-icons">
                <a href="user_dashboard.php">Back</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>