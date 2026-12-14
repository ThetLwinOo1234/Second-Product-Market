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

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $productName = $_POST['productName'];
    $productPrice = $_POST['productPrice'];
    $productDescription = $_POST['productDescription'];
    $phoneNumber = $_POST['phnum'];

    // Handle image upload
    $targetDir = "uploads/";
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true); // Create directory if not exists
    }

    $imageFile = $_FILES['productImage']['name'];
    $targetFile = $targetDir . basename($imageFile);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Validate image file
    if (isset($_FILES['productImage']) && $_FILES['productImage']['tmp_name']) {
        $check = getimagesize($_FILES['productImage']['tmp_name']);
        if ($check === false) {
            die("Error: File is not an image.");
        }
    }

    // Check file size (max 5MB)
    if ($_FILES['productImage']['size'] > 5000000) {
        die("Error: Your file is too large.");
    }

    // Allow only certain file formats (JPG, JPEG, PNG, GIF)
    if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        die("Error: Only JPG, JPEG, PNG & GIF files are allowed.");
    }

    if (move_uploaded_file($_FILES['productImage']['tmp_name'], $targetFile)) {
        // Insert into database
        $sql = "INSERT INTO req_product (product_name, product_price, description, phone_number, product_img, user_id)
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sdsssi", $productName, $productPrice, $productDescription, $phoneNumber, $targetFile, $user_id);

        if ($stmt->execute()) {
            // Get the last inserted request_id
            $request_id = $stmt->insert_id;
            
            // Store request_id in session
            $_SESSION['request_id'] = $request_id;

            // Calculate 5% of the product price
            $paymentAmount = $productPrice * 0.05;

            // Redirect to payment page with the amount
            header("Location: PaymentForm.php?payAmount=" . $paymentAmount);
            exit();
        } else {
            die("Error: " . $stmt->error);
        }
        
        $stmt->close();
    } else {
        die("Error: There was an issue uploading your file.");
    }
}

$conn->close();
?>
