<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("Error: User is not logged in.");
}

// Ensure `request_id` is set
if (!isset($_SESSION['request_id'])) {
    die("Error: Request ID is missing.");
}

$request_id = $_SESSION['request_id'];
$payAmount = $_GET['payAmount'] ?? '';  // Get amount from URL (if available)
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Order Form</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #4b88e3;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            width: 350px;
            position: relative;
        }
        .form-container::before {
            content: "";
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 5px;
            background: #5b84b1ff;
            border-radius: 10px;
        }
        .logo {
            text-align: center;
            font-weight: 800;
            font-size: 30px;
            color: #5b84b1ff;
            margin-bottom: 10px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .ticket-type {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0;
        }
        .btn {
            width: 100%;
            background:rgb(210, 30, 30);
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        .btn:hover {
            background: #8d5858;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="logo">Payment Form</div>
        <h4 style="text-align:center;">If you post a product on the website, you will be pay <span style="color: red;">5 percent</span>  of the product price.</h4>
        <form action="pay.php" method="post" enctype="multipart/form-data">
            <label>Pay Amount</label>
            <input type="text" name="payAmount" value="<?php echo isset($_GET['payAmount']) ? htmlspecialchars($_GET['payAmount']) : ''; ?>" readonly>

            <label>Pay Account</label>
            <input type="text" placeholder="Enter your account" name="payAccount" required>
            
            <div class="ticket-type">
                <span>Pay Type</span>
                <select name="payType">
                    <option>KBZ Pay</option>
                    <option>Wave Pay</option>
                    <option>AYA Pay</option>
                    <option>Pay Pal</option>
                </select>
            </div>
           
            <div class="ticket-type">
                <span>Payment Image</span>
                <input type="file" name="payImage" required>
            </div>        
            
            <button class="btn">Continue to Payment</button>
        </form>
    </div>
</body>
</html>  


