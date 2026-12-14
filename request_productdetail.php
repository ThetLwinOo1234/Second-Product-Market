<?php
// Database connection
$conn = new mysqli("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

if (isset($_GET['request_id'])) {
    $user_id = $_GET['request_id'];
    $stmt = $conn->prepare("SELECT * FROM req_product WHERE request_id = ?");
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
    <link rel="stylesheet" href="productStyle.css">
</head>
<body>
    <div class="profile-card">
        <div class="left-panel">
            <img src="<?php echo $user['product_img']; ?>" alt="Profile Picture" class="profile-pic">
            <h2>Request ID:  <?php echo $user['request_id']; ?></h2>
            <p><?php echo $user['product_name']; ?></p>
        </div>
        <div class="right-panel">
            <h3>Information</h3>
            <p><strong>Post User :</strong> <?php echo $user['user_id']; ?></p>
            <p><strong>Price :</strong> <?php echo $user['product_price']; ?></p>
            <p><strong>Phone:</strong><?php echo $user['phone_number']; ?></p>
            <h3>Description</h3>
            <p></strong><?php echo $user['description']; ?></p>
            <div class="social-icons">
                <a href="Request_Product.php">Back</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>