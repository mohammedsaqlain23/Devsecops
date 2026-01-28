<?php
	session_start();
	session_destroy();
	require_once('config.php');

	$status=1;
	$alert_flag=0;
	if(isset($_GET['status']))
	{
		$status = $_GET['status'];
	}
	if($status==0)
	{
	?>
		<script> alert("Login Failed!! Check username and password");
		document.location="index.php";
		</script>
	<?php
	}
	if($status==2)
	{
		$message = "<span style=\"color:green;font-size:1.5em\">You have successfully logged out.</span>";
		$alert_flag=1;
		?><script>//alert("Submitted Successfully");document.location="view_emp.php";</script><?php
	}
	if($status==3)
	{
		$message = "<span style=\"color:red;font-size:1.5em\">Session Expired!! Login Again.</span>";
		$alert_flag=2;
		?><script>//alert("Error!!");document.location="add_emp.php";</script><?php
	}
	if($status==5)
	{
		$message = "<span style=\"color:red;font-size:1.5em\">Ooops..! Too Many Attempts.."?><br><?php "Kindly Contact Adminstrator To Reset The Password."?><br/><?php " Thank Your</span>";
		$alert_flag=3;
		?><script>//alert("Error!!");document.location="add_emp.php";</script><?php
	}
?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS</title>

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
					<li><a href="register.php">Register</a></li>
				</ul>
			</div>
		</div>
	</div>
	<div class="login-wrap d-flex align-items-center flex-wrap justify-content-center">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-md-6 col-lg-7">
					<img src="vendors/images/login-page-img.png" alt="">
				</div>
				<div class="col-md-6 col-lg-5">
					<div class="login-box bg-white box-shadow border-radius-10">
						<div class="login-title">
							<h2 class="text-center text-primary">Login To HRMS</h2>
						</div>
						<form method="POST" action="login_validation.php">
							<div class="input-group custom">
								<input name="f_username" type="text" class="form-control form-control-lg" placeholder="Eamil ID">
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="icon-copy dw dw-user1"></i></span>
								</div>
							</div>
							<div class="input-group custom">
								<input name="f_password" type="password" class="form-control form-control-lg" placeholder="Password">
								<input type="hidden" name="fcm" id="fcm" value="">
								<div class="input-group-append custom">
									<span class="input-group-text"><i class="dw dw-padlock1"></i></span>
								</div>
							</div>
							<div class="row pb-30">
								<div class="col-6">
									<!--<div class="custom-control custom-checkbox">
										<input type="checkbox" class="custom-control-input" id="customCheck1">
										<label class="custom-control-label" for="customCheck1">Remember</label>
									</div>-->
								</div>
								<div class="col-6">
									<div class="forgot-password"><a href="forgot_password.php">Forgot Password</a></div>
								</div>
							</div>
							<div class="row">
								<div class="col-sm-12">
									<div class="input-group mb-0">
										<!--
											use code for form submit
											<input class="btn btn-primary btn-lg btn-block" type="submit" value="Sign In">
										-->
										<button class="btn btn-primary btn-lg btn-block" name="login">Sign In</button>
									</div>
									<div class="font-16 weight-600 pt-10 pb-10 text-center" data-color="#707373">OR</div>
									<div class="input-group mb-0">
										<a class="btn btn-outline-primary btn-lg btn-block" href="register.php">Register To Create Account</a>
									</div>
								</div>
							</div>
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
	<!-- Sweetalert 2 -->
	<script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
	<script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>
	
	<script >
		  $(function () {

			<?php if ($alert_flag==1){?>
			Swal.fire({
				title: 'Success!',
				text: 'Successfully Logout!',
				icon: 'success',
			}).then(function() {
				window.location = "index.php";
			});
		<?php }else if($alert_flag==2){ ?>
			
			Swal.fire({
				title: 'Oops!',
				text: 'Session Expired!! Login Again.!',
				icon: 'error'
			}).then(function() {
				// window.location = "vendor.php";
			});
		<?php }else if($alert_flag==3){ ?>
			
			Swal.fire({
				title: 'Oops!',
				text: 'Your Account is Temporarily Locked Due To Many Attempts. Kindly Contact Administrator.',
				icon: 'error'
			}).then(function() {
				// window.location = "vendor.php";
			});
			<?php
		 }
		 $alert_flag=0;
		 ?>

		});
	</script>

</body>
</html>
