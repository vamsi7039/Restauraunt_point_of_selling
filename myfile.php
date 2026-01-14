<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
include('config/code-generator.php');
check_login();
if (isset($_POST['make'])) {
	$customer_id = $_SESSION['customer_id'];
	$customer_name = $_POST['customer_name'];
	$order_id = $_POST['order_code'];
	$order_code  = $_POST['order_code'];
	$tim = $_POST['bookingTime'];
	$restaur = $_POST['restaurants'];
	$res = $_POST['TableType'];

	//Insert Captured information to a database table
	$postQuery = "INSERT INTO rpos_table (booking_id,customer_id,customer_name,restaurant_name,table_type,time_slot) VALUES(?,?,?,?,?,?)";
	$postStmt = $mysqli->prepare($postQuery);
	$rc = $postStmt->bind_param('ssssss', $order_id, $customer_id, $customer_name,$restaur, $res, $tim);
	$postStmt->execute();
	if ($postStmt) {
		$success = "Order Submitted" && header("refresh:1; url=payments.php");
	} else {
		$err = "Please Try Again Or Try Later";
	}
}
require_once('partials/_head.php');
?>

<body>
	<!-- Sidenav -->
	<?php
	require_once('partials/_sidebar.php');
	?>
	<!-- Main content -->
	<div class="main-content">
		<!-- Top navbar -->
		<?php
		require_once('partials/_topnav.php');
		?>
		<!-- Header -->
		<div style="background-image: url(../admin/assets/img/theme/restro00.jpg); background-size: cover;" class="header  pb-8 pt-5 pt-md-8">
			<span class="mask bg-gradient-dark opacity-8"></span>
			<div class="container-fluid">
				<div class="header-body">
				</div>
			</div>
		</div>
		<!-- Page content -->
		<div class="container-fluid mt--8">
			<!-- Table -->
			<div class="row">
				<div class="col">
					<div class="card shadow">
						<div class="card-header border-0">
							<h3>Please Fill All Fields</h3>
						</div>
						<div class="card-body">
							<form method="POST" enctype="multipart/form-data">
								<div class="form-row">
									<div class="col-md-6">
										<label>Customer Name</label>
										<?php
										//Load All Customers
										$customer_id = $_SESSION['customer_id'];
										$ret = "SELECT * FROM  rpos_customers WHERE customer_id = '$customer_id' ";
										$stmt = $mysqli->prepare($ret);
										$stmt->execute();
										$res = $stmt->get_result();
										while ($cust = $res->fetch_object()) {
										?>
											<input class="form-control" readonly name="customer_name" value="<?php echo $cust->customer_name; ?>">
										<?php } ?>
										<input type="hidden" name="order_id" value="<?php echo $orderid; ?>" class="form-control">
									</div>
									<div class="col-md-6">
										<label>Order Code</label>
										<input type="text" readonly name="order_code" value="<?php echo $alpha; ?>-<?php echo $beta; ?>" class="form-control" value="">
									</div>
								</div>
								<hr>
								<?php
								$case_got = $_GET['a'];
								if ($case_got == 1) {
									$res = "Two Seat Table";
								} else {
									$res = "Four Seat Table";
								}
								?>
								<div class="form-row">
									<div class="col-md-6">
										<label>Table Type</label>
										<input type="text" readonly name="TableType" value="<?php echo $res; ?>" class="form-control">
									</div>
									<div class="col-md-6">
										<label for="bookingTime">Date<span style="color: red;">*</span></label><br>
										<input type="datetime-local" id="bookingTime" name="bookingTime" required style="margin-top: 0.7rem;">
									</div>
								</div>
								<br>
								<div class="form-row">
									<div class="col-md-6">
										<label for="restaurants">Choose a Restaurant:</label>
										<select id="restaurants" name="restaurants">
											<option value="Barkaas">Barkaas</option>
											<option value="KFC">KFC</option>
											<option value="Arabina Alfa">Arabina Alfa</option>
											<!-- <option value="audi">Audi</option> -->
										</select>
									</div>
								</div>
								<br>
								<div class="form-row">
									<div class="col-md-6">
										<input type="submit" name="make" value="Book Table" class="btn btn-success">
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
			<!-- Footer -->
			<?php
			require_once('partials/_footer.php');
			?>
		</div>
	</div>
	<!-- Argon Scripts -->
	<?php
	require_once('partials/_scripts.php');
	?>
</body>

</html>