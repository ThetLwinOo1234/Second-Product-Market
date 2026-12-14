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
			<li>
				<a href="admin.php">
					<i class='bx bxs-dashboard bx-sm' ></i>
					<span class="text">Dashboard</span>
				</a>
			</li>
			<li>
				<a href="#">
				<i class='bx bxs-group bx-sm' ></i>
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
					<span class="text">Post Product</span>
				</a>
			</li>
			<li class="active">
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
				<a href="#" class="logout">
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
							<a class="active" href="admin.php">Home</a>
						</li>
					</ul>
				</div>
			</div>

			<?php
$conn = new mysqli("localhost", "root", "Thet123_", "Used_Product_MarketPlace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM payment ORDER BY pay_id DESC";
$result = $conn->query($sql);
?>
</table>



			<div class="table-data">
				<div class="order">
					<div class="head">
						<h3>Payment List</h3>
						<i class='bx bx-search' ></i>
						<i class='bx bx-filter' ></i>
					</div>
					<table>
						<thead>
							<tr>
                                <th>Pay Id</th>
								<th>Request ID</th>
								<th>User ID</th>
                                <th>Pay amount</th>
								<th>Status</th>
                                <th></th>
							</tr>
						</thead>
                        <?php while($row = $result->fetch_assoc()) { ?>
						<tbody>
							<tr>
                                 <td><?php echo $row['pay_id']; ?></td>
								<td><p><?php echo $row['request_id']; ?></p></td>
								<td><?php echo $row['user_id']; ?></td>
                                <td><?php echo $row['pay_amount']; ?></td>
								<td><button class="status completed"><a href="paydetail.php?pay_id=<?php echo $row['pay_id']; ?>"  style='color: white;'>Detail</a></button></td>
                            <?php   echo "<td><button class='status completed delete'><a style='color: white;' href='deletePay.php?id=" . $row['pay_id'] . "' onclick='return confirm(\"Are you sure you want to delete this record?\");'>Delete</a></button></td>" ?>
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
	



	<script src="admin.js"></script>
</body>
</html>
<?php $conn->close(); ?>