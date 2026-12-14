<?php
$conn = new mysqli("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Approve or Reject Action
if (isset($_GET['action']) && isset($_GET['request_id'])) {
    $id = $_GET['request_id'];
    
    if ($_GET['action'] == 'approve') {
        // Move Approved Data to Post_Product Table
        $conn->query("INSERT INTO Post_Product (product_name, description, product_img, user_id, phone_number, product_price) 
                      SELECT product_name, description, product_img, user_id, phone_number, product_price FROM req_product WHERE request_id=$id");
        
        // Update Status to Approved in req_product Table
        $conn->query("UPDATE req_product SET status='approved' WHERE request_id=$id");
    } elseif ($_GET['action'] == 'reject') {
        // Update Status to Rejected in req_product Table
        $conn->query("delete from req_product WHERE request_id=$id");
    }
}

$sql = "SELECT * FROM req_product WHERE status='pending' ORDER BY request_id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel='stylesheet'>
    <!-- My CSS -->
    <link rel="stylesheet" href="admin.css">
    <title>AdminHub</title>
</head>
<body>
    <!-- SIDEBAR -->
    <section id="sidebar">
        <a href="#" class="brand">
            <i class='bx bxs-smile bx-lg'></i>
            <span class="text">AdminHub</span>
        </a>
        <ul class="side-menu top">
            <li>
                <a href="admin.php">
                    <i class='bx bxs-dashboard bx-sm'></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="user_dashboard.php">
                    <i class='bx bxs-group bx-sm'></i>
                    <span class="text">User</span>
                </a>
            </li>
            <li class="active">
                <a href="Request_Product.php">
                    <i class='bx bxs-doughnut-chart bx-sm'></i>
                    <span class="text">Request Product</span>
                </a>
            </li>
            <li>
                <a href="Post_Product.php">
                    <i class='bx bxs-dollar-circle'></i>
                    <span class="text">Post Product</span>
                </a>
            </li>
            <li>
				<a href="paymentdash.php">
					<i class='bx bxs-message-dots bx-sm' ></i>
					<span class="text">Payment</span>
				</a>
			</li>
        </ul>
        <ul class="side-menu bottom">
            <li>
                <a href="#">
                    <i class='bx bxs-cog bx-sm bx-spin-hover'></i>
                    <span class="text">Settings</span>
                </a>
            </li>
            <li>
                <a href="#" class="logout">
                    <i class='bx bx-power-off bx-sm bx-burst-hover'></i>
                    <span class="text">Logout</span>
                </a>
            </li>
        </ul>
    </section>
    <!-- SIDEBAR -->

    <!-- CONTENT -->
    <section id="content">
        <!-- NAVBAR -->
        <nav>
            <i class='bx bx-menu bx-sm'></i>
            <a href="#" class="nav-link">Categories</a>
            <form action="#">
                <div class="form-input">
                    <input type="search" placeholder="Search...">
                    <button type="submit" class="search-btn"><i class='bx bx-search'></i></button>
                </div>
            </form>
            <input type="checkbox" class="checkbox" id="switch-mode" hidden />
            <label class="swith-lm" for="switch-mode">
                <i class="bx bxs-moon"></i>
                <i class="bx bx-sun"></i>
                <div class="ball"></div>
            </label>
            

            <!-- Profile Menu -->
            <a href="#" class="profile" id="profileIcon">
                <img src="https://placehold.co/600x400/png" alt="Profile">
            </a>
            <div class="profile-menu" id="profileMenu">
                <ul>
                    <li><a href="#">My Profile</a></li>
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Log Out</a></li>
                </ul>
            </div>
        </nav>
        <!-- NAVBAR -->

        <!-- MAIN -->
        <main>
            <div class="head-title">
                <div class="left">
                    <h1>Dashboard</h1>
                    <ul class="breadcrumb">
                        <li>
                            <a href="#">Dashboard</a>
                        </li>
                        <li><i class='bx bx-chevron-right'></i></li>
                        <li>
                            <a class="active" href="#">Request Product</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="table-data">
                <div class="order">
                    <div class="head">
                        <h3>Request Product</h3>
                        <i class='bx bx-search'></i>
                        <i class='bx bx-filter'></i>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Product</th>
                                <th>User ID</th>
                                <th>Status</th>
                                <th>Actions</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <?php while($row = $result->fetch_assoc()) { ?>
                        <tbody>
                            <tr>
                                <td><?php echo $row['request_id']; ?></td>
                                <td><?php echo $row['product_name']; ?></td>
                                <td><?php echo $row['user_id']; ?></td>
                                <td><?php echo ucfirst($row['status']); ?></td>
                                <td>
                                    <button class="status completed"><a style='color: white;' href="request_productdetail.php?request_id=<?php echo $row['request_id']; ?>">Detail</a></button>
                                </td><td>
                                    <button class="status completed" style="background: green;">
                                        <a style='color: white;' href="?action=approve&request_id=<?php echo $row['request_id']; ?>">Approve</a>
                                    </button>
                                    </td>
                                    <td>
                                    <button class="status completed delete">
                                        <a style='color: white;' href="?action=reject&request_id=<?php echo $row['request_id']; ?>">Reject</a>
                                    </button>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <!-- MAIN -->
    </section>
    <!-- CONTENT -->

    <?php $conn->close(); ?>

    <script src="admin.js"></script>
</body>
</html>
