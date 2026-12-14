<?php
session_start(); // Start session at the beginning

// Database connection
$con = mysqli_connect("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in.");
}

$user_id = $_SESSION['user_id']; // Retrieve logged-in user ID

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $bio = $_POST['bio'];

    // Fetch existing user data (to keep the old image if no new one is uploaded)
    $get_user_query = "SELECT user_img FROM user WHERE user_id = ?";
    $get_stmt = $con->prepare($get_user_query);
    $get_stmt->bind_param("i", $user_id);
    $get_stmt->execute();
    $result = $get_stmt->get_result();
    $user_data = $result->fetch_assoc();
    $get_stmt->close();

    // Default to existing user image
    $image_path = $user_data['user_img'];

    // Check if a new profile image is uploaded
    if (isset($_FILES['profileImage']) && $_FILES['profileImage']['error'] === 0) {
        $profile_image = $_FILES['profileImage'];
        $targetDir = "uploads/";
        $imageFileName = basename($profile_image['name']);
        $image_path = $targetDir . $imageFileName;

        // Validate image file
        $allowed_types = ["jpg", "jpeg", "png", "gif"];
        $imageFileType = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));

        if (!in_array($imageFileType, $allowed_types)) {
            die("Error: Only JPG, JPEG, PNG & GIF files are allowed.");
        }

        // Check file size (max 5MB)
        if ($_FILES['profileImage']['size'] > 5000000) {
            die("Error: File size must be less than 5MB.");
        }

        // Move uploaded file
        if (!move_uploaded_file($_FILES['profileImage']['tmp_name'], $image_path)) {
            die("Error: There was a problem uploading your file.");
        }
    }

    // Update user profile in the database
    $update_query = "UPDATE user SET user_name = ?, email = ?, bio = ?, user_img = ? WHERE user_id = ?";
    $update_stmt = $con->prepare($update_query);
    $update_stmt->bind_param("ssssi", $username, $email, $bio, $image_path, $user_id);

    if ($update_stmt->execute()) {
        // Refresh session data
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['bio'] = $bio;
        $_SESSION['user_img'] = $image_path;

        header("Location: vp.php"); // Redirect back to profile page
        exit();
    } else {
        echo "Error: " . $update_stmt->error;
    }

    $update_stmt->close();
}

$con->close();
?>
