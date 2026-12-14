<?php
$servername = "localhost";
$username = "root"; 
$password = "Thet123_";
$database = "Used_Product_MarketPlace";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT COUNT(*) AS total FROM user";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$totalRows = $row['total'];

$sql1 = "SELECT COUNT(*) AS total FROM Req_Product";
$result1 = $conn->query($sql1);
$row1 = $result1->fetch_assoc();
$totalRows1 = $row1['total'];

$sql2 = "SELECT COUNT(*) AS total FROM Post_Product";
$result2 = $conn->query($sql);
$row2 = $result2->fetch_assoc();
$totalRows2 = $row2['total'];



// Close Connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
	<link href='https://unpkg.com/boxicons@2.1.4/dist/boxicons.js' rel='stylesheet'>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel='stylesheet'>

	<!-- My CSS -->
	<link rel="stylesheet" href="admin.css">

	<title>AdminHub</title>
</head>
<body>
	<!-- SIDEBAR -->
	<section id="sidebar">
		<a href="#" class="brand">
			<i class='bx bxs-smile  bx-lg'></i>
			<span class="text">AdminHub</span>
		</a>
		<ul class="side-menu top">
			<li class="active">
				<a href="#">
					<i class='bx bxs-dashboard bx-sm' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>
			<li>
				<a href="user_dashboard.php">
				<i class='bx bxs-group bx-sm' ></i>
					<!-- <i class='bx bxs-shopping-bag-alt bx-sm' ></i> -->
					<span class="text">User</span>
				</a>
			</li>
			<li>
				<a href="Request_Product.php">
					<i class='bx bxs-doughnut-chart bx-sm' ></i>
					<span class="text">Request Product</span>
				</a>
			</li>
			<li>
				<a href="Post_Product.php">
				<i class='bx bxs-dollar-circle' ></i>
					<!-- <i class="fa-brands fa-product-hunt"></i> -->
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
					<i class='bx bxs-cog bx-sm bx-spin-hover' ></i>
					<span class="text">Settings</span>
				</a>
			</li>
			<li>
				<a href="login.php" class="logout">
					<i class='bx bx-power-off bx-sm bx-burst-hover' ></i>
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
    <i class='bx bx-menu bx-sm' ></i>
    <a href="#" class="nav-link">Categories</a>
    <form action="#">
        <div class="form-input">
            <input type="search" placeholder="Search...">
            <button type="submit" class="search-btn"><i class='bx bx-search' ></i></button>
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
						<li><i class='bx bx-chevron-right' ></i></li>
						<li>
							<a class="active" href="#">Home</a>
						</li>
					</ul>
				</div>
			</div>

			<ul class="box-info">
				<li>
				<i class='bx bxs-group bx-sm' ></i>
					<span class="text">
						<h3><?php echo $totalRows; ?></h3>
						<p>User</p>
					</span>
				</li>
				<li>
				<i class='bx bxs-doughnut-chart bx-sm' ></i>
					<span class="text">
						<h3><?php echo $totalRows1; ?></h3>
						<p>Request Product</p>
					</span>
				</li>
				<li>
				<i class='bx bxs-calendar-check' ></i>
					<span class="text">
						<h3><?php echo $totalRows2; ?></h3>
						<p>Post Product</p>
					</span>
				</li>
			</ul>


			
		</main>
		<!-- MAIN -->
	</section>
	<!-- CONTENT -->
	

	<script src="admin.js"></script>
</body>
</html>