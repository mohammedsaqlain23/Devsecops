<?php
include("config.php");
include("a_authenticate.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");

//~ $generate_no=$_GET['generate_no'];
//~ $idds=$_GET['empid'];

$added=0;
$deleted=0;
$update_ay=0;



	

?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Salary</title>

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
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">
</head>
<body>
	<?php
	include("includes/header.php");
	include("includes/sidebar.php");?>
	
	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Salary</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Salary</li>
								</ol>
							</nav>
						</div>
					</div>
				</div>
				<!-- Export Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">
						<h4 class="text-blue h4"></h4>
					</div>
					<div class="pb-20">
						<table class="data-table table stripe hover nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Receipt No</th>
									<th>Month</th>
									<th>Generated date time</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
									//~ $empdi=$_GET['empid'];
									$random = rand(1,9999);
									$queries=mysqli_query($con,"select * from salary_mmp where s_eid='$cid' group by s_date_month order by s_date_month asc");
									$i=1;
									while($gojo=mysqli_fetch_assoc($queries))
									{
										$s_id=$gojo['s_id'];
										$s_eid=$gojo['s_eid'];
										$s_ss_id=$gojo['s_ss_id'];
										$s_date_month=$gojo['s_date_month'];
										$s_amount=$gojo['s_amount'];
										$s_random=$gojo['s_random'];
										$s_created_at=$gojo['s_created_at'];

									?>
									<tr>
										<td class="table-plus"><?php echo $i;?></td>
										<td><?php echo $s_random;?></td>
										<td><?php echo date("M Y",strtotime($s_date_month));?></td>
										<td><?php echo date("d-m-Y h:i A",strtotime($s_created_at));?></td>
										<td>
											<div class="btn-list">
												<a class="btn btn-info" target="_blank" href="view_payslip.php?random=<?php echo $random;?>&empid=<?php echo $cid;?>&date=<?php echo $s_date_month;?>&reciptno=<?php echo $s_random;?>" ><i class="icon-copy dw dw-eye"></i> View</a>
											</div>
										</td>
									</tr>
									<?php
									$i++;
									}
								?>
							</tbody>
						</table>
					</div>
				</div>
				<!-- Export Datatable End -->
			</div>
			<?php include("includes/footer.php");?>
		</div>

	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script></body>
	<!-- Sweetalert 2 -->
<script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>

</html>
