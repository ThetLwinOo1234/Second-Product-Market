<?php
$servername = "localhost";
$username = "root";  // Your MySQL username
$password = "Thet123_";  // Your MySQL password
$dbname = "Used_Product_MarketPlace";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // SQL Query to Delete Record
    $sql = "DELETE FROM user WHERE user_id=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Record Deleted Successfully'); window.location.href='user_dashboard.php';</script>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
}

$conn->close();
?>