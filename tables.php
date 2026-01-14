<?php
session_start();
include('config/config.php');
include('config/checklogin.php');
check_login();

require_once('partials/_head.php');
?>
<head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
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
		<div style="margin-top:2rem">
		<div style="display:flex; flex-direction:row; justify-content:space-around;width:50%">

			<div class="card" style="width: 18rem;height:20rem;">
				<img class="card-img-top" src="../admin/assets/img/twosit.jpg" height="200px" width=auto alt="Card image cap">
				<div class="card-body">
					<h5 class="card-title">Two seat Table</h5>
					<a href="myfile.php?a=1" class="btn btn-primary">Book Now</a>
				</div>
			</div>
			<div class="card" style="width: 18rem;">
				<img class="card-img-top" src="../admin/assets/img/foursit.jpg" height="200px" width=auto alt="Card image cap">
				<div class="card-body">
					<h5 class="card-title">Four seat Table</h5>
					<a href="myfile.php?a=2" class="btn btn-primary">Book Now</a>
				</div>
			</div>
		</div></div>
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