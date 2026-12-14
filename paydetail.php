<?php
// Database connection
$conn = new mysqli("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

if (isset($_GET['pay_id'])) {
    $user_id = $_GET['pay_id'];
    $stmt = $conn->prepare("SELECT * FROM payment WHERE pay_id = ?");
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
    <link rel="stylesheet" href="pay.css">
</head>
<body>
    <div class="profile-card">
        <div class="left-panel">
            <img src="<?php echo $user['pay_img']; ?>" alt="Profile Picture" class="profile-pic">
            <h2>Payment ID:  <?php echo $user['pay_id']; ?></h2>
        </div>
        <div class="right-panel">
            <h3>Information</h3>
            <p><strong>Pay User :</strong> <?php echo $user['user_id']; ?></p>
            <p><strong>Pay Amount :</strong> <?php echo $user['pay_amount']; ?></p>
            <p><strong>Pay Type:</strong><?php echo $user['pay_type']; ?></p>
            <div class="social-icons">
                <a href="paymentdash.php">Back</a>
            </div>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>