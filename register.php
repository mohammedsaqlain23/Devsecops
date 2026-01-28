<?php
include("config.php");
date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");
$today1 = date("Y-m-d");


$alert_flag=0;
if(isset($_POST['registration']))
{

}
?>

<!DOCTYPE html>
<html>

<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Registration</title>

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="vendors/images/HRMS-only-logo-removebg-preview.png">
	<link rel="icon" type="image/png" sizes="32x32" href="vendors/images/HRMS-only-logo-removebg-preview.png">
	<link rel="icon" type="image/png" sizes="16x16" href="vendors/images/HRMS-only-logo-removebg-preview.png">

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/jquery-steps/jquery.steps.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">
</head>

<body class="login-page">
	<div class="login-header box-shadow">
		<div class="container-fluid d-flex justify-content-between align-items-center">
			<div class="brand-logo">
				<a href="index.php">
					<img src="vendors/images/hrms-high-resolution-logo-transparent.png" alt="">
				</a>
			</div>
			<div class="login-menu">
				<ul>
					<li><a href="index.php">Login</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="register-page-wrap d-flex align-items-center flex-wrap justify-content-center">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-6 col-lg-7">
					<img src="vendors/images/register-page-img.png" alt="">
				</div>
				<div class="col-md-6 col-lg-5">
					<div class="pd-20 card-box mb-30">
						<h5 style="text-align:center;">Basic Account Credentials</h5>
						<hr>
							<form method="POST" action="">
								<div class="form-group">
									<label style="font-weight:bold;">Select Role<i class="text-danger">*</i></label>
									<select class="selectpicker form-control" name="role" required>
										<option selected>Select Role</option>
										<option value="Admin">Admin</option>
										<option value="Emp">Employee</option>
									</select>
								</div>
								<div class="form-group">
									<label style="font-weight:bold;">Email<i class="text-danger">*</i></label>
									<input type="email" class="form-control" name="email" placeholder="Enter the Email" required>
								</div>
								<div class="form-group">
									<label style="font-weight:bold;">Name<i class="text-danger">*</i></label>
									<input type="text" class="form-control" name="name" placeholder="Enter the Username" required>
								</div>
								<div class="form-group">
									<label style="font-weight:bold;">Password<i class="text-danger">*</i></label>
									<input type="password" class="form-control" name="password" required>
								</div>
								<div class="form-group">
									<label style="font-weight:bold;">Confirm Password<i class="text-danger">*</i></label>
									<input type="password" class="form-control" name="c_password" required>
								</div>
								<button class="btn btn-primary" type="submit" name="registration">Submit</button>
							</form>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/jquery-steps/jquery.steps.js"></script>
	<script src="vendors/scripts/steps-setting.js"></script>
</body>
</html>
