<?php
session_start(); // Start the session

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

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Error: User is not logged in.");
}

$user_id = $_SESSION['user_id']; // Retrieve user ID from session

// Get request_id (assuming it is stored in session)
if (!isset($_SESSION['request_id'])) {
    die("Error: Request ID is missing.");
}
$request_id = $_SESSION['request_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $payAmount = $_POST['payAmount'];
    $payAccount = $_POST['payAccount'];
    $payType = $_POST['payType']; 

    // Handle image upload
    $targetDir = "uploads/";
    $imageFile = $_FILES['payImage']['name'];
    $targetFile = $targetDir . basename($imageFile);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Validate image file
    if (isset($_FILES['payImage']) && $_FILES['payImage']['tmp_name']) {
        $check = getimagesize($_FILES['payImage']['tmp_name']);
        if ($check === false) {
            echo "File is not an image.";
            $uploadOk = 0;
        }
    }

    // Check file size (max 5MB)
    if ($_FILES['payImage']['size'] > 5000000) {
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow only certain file formats (JPG, JPEG, PNG, GIF)
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
        $uploadOk = 0;
    }

    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES['payImage']['tmp_name'], $targetFile)) {
            // Insert into database
            $sql = "INSERT INTO payment (request_id, user_id, pay_amount, pay_account, pay_img, pay_type)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iidsss", $request_id, $user_id, $payAmount, $payAccount, $targetFile, $payType);

            if ($stmt->execute()) {
                header("Location: paymentful.php");
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}

$conn->close();
?>
