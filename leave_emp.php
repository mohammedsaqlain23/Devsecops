<?php
include("config.php");
include("a_authenticate.php");
include("idtoname.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");

if(isset($_POST['search']))
{
	$year_select=$_POST['year_select'];
}


?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Leaves Details</title>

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
								<h4>Leaves Details</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Leaves Details</li>
								</ol>
							</nav>
						</div>
					</div>
				</div>
				<!-- Export Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20" style="justify-items: anchor-center;">
						<form method="POST">
							<div class="row">
								<div class="col">
									<div class="form-group">
										<label>Year <span class="text-danger">*</span></label>
										<select class="form-control select2" name="year_select" required>
											<option selected>Select Year</option>
											<?php
												$year_info=mysqli_query($con,"select * from new_leave_year where l_empid='$cid'");
												while($llo=mysqli_fetch_assoc($year_info))
												{
													$l_year_id=$llo['l_year_id'];
													$l_year_name=$llo['l_year_name'];
													$l_start_date=$llo['l_start_date'];
													$l_end_date=$llo['l_end_date'];
													if($l_year_id==$year_select)
													{
														?><option value="<?php echo $l_year_id;?>" selected><?php echo $l_year_name."( ".$l_start_date." - ".$l_end_date." )";?></option><?php
													}
													else
													{
														?><option value="<?php echo $l_year_id;?>"><?php echo $l_year_name."( ".$l_start_date." - ".$l_end_date." )";?></option><?php
													}
												}
												?>
										</select>
									</div>
								</div>
								<div class="col">
									<div class="form-group" style="margin-top:17%">
										<button class="btn btn-primary" type="submit" name="search">Search</button>
									</div>
								</div>
							</div>
						</form>
					</div>
					<hr>
					<?php
					if(isset($_POST['search']))
					{
						$year_select=$_POST['year_select'];
						?>
					<div class="pb-20">
						<h4 class="text-blue h4" style="text-align:center;">Leave Assinged Details</h4>
						<table class="data-table table stripe hover nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Leave Name</th>
									<th>Leave Code</th>
									<th>Leave Desc</th>
									<th>Assinged</th>
									<th>Used</th>
									<th>Balance</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$shuffles = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
								$random=str_shuffle($shuffles);
								$queries=mysqli_query($con,"select * from new_leave_assign_mmp where l_assign_yearid='$year_select'");
								$i=1;
								
								while($gojo=mysqli_fetch_assoc($queries))
								{
									$l_assign_id=$gojo['l_assign_id'];
									$l_assign_yearid=$gojo['l_assign_yearid'];
									$l_assign_e_id=$gojo['l_assign_e_id'];
									$l_assign_type_id=$gojo['l_assign_type_id'];
									$l_assign_count=$gojo['l_assign_count'];

									$total_leaves_used=0;
									$get_leave_type=mysqli_query($con,"select * from leave_type_mmp where lt_id='$l_assign_type_id'");
									while($lopi=mysqli_fetch_assoc($get_leave_type))
									{
										$lt_id=$lopi['lt_id'];
										$lt_name=$lopi['lt_name'];
										$lt_code=$lopi['lt_code'];
										$lt_desc=$lopi['lt_desc'];
										$lt_status=$lopi['lt_status'];
									}

									$get_leave_applied=mysqli_query($con,"select * from leave_applied_mmp where la_type_id='$lt_id'");
									if(mysqli_num_rows($get_leave_applied)>0)
									{
										while($lopii=mysqli_fetch_assoc($get_leave_applied))
										{
											$l_total=$lopii['la_total'];
											$total_leaves_used=$total_leaves_used+$l_total;
										}
										?>
											<tr>
												<td class="table-plus"><?php echo $i;?></td>
												<td><?php echo $lt_name;?></td>
												<td><?php echo $lt_code;?></td>
												<td><?php echo $lt_desc;?></td>
												<td><?php echo $l_assign_count;?></td>
												<td><?php echo $total_leaves_used;?></td>
												<td><?php echo $l_assign_count-$total_leaves_used;?></td>
											</tr>
											<?php
											$i++;
									}
									else
									{
										?>
										<tr>
											<td class="table-plus"><?php echo $i;?></td>
											<td><?php echo $lt_name;?></td>
											<td><?php echo $lt_code;?></td>
											<td><?php echo $lt_desc;?></td>
											<td><?php echo $l_assign_count;?></td>
											<td><?php echo "0";?></td>
											<td><?php echo $l_assign_count;?></td>
										</tr>
										<?php
										$i++;
									}
								}
								?>
							</tbody>
						</table>
					</div>
					<hr>
					<div class="pb-20">
						<h4 class="text-blue h4" style="text-align:center;">Leave History</h4>
						<table class="data-table table stripe hover nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Start Date</th>
									<th>End Date</th>
									<th>Total Days</th>
									<th>Leave Type</th>
									<th>Leave Duration</th>
									<th>Reason</th>
									<th>Remark</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php
								//~ $empids=$_GET['empid'];
								$queries=mysqli_query($con,"select * from leave_applied_mmp where la_emp_id='$cid' order by la_id desc");
								$i=1;
								while($gojo=mysqli_fetch_assoc($queries))
								{
									$l_id=$gojo['la_id'];
									$l_assign_id=$gojo['la_year_id'];
									$l_emp_id=$gojo['la_emp_id'];
									$l_type=$gojo['la_type_id'];
									$l_reason=$gojo['la_reason'];
									$l_half_full_multi=$gojo['la_half_full_multi'];
									$l_start_date=$gojo['la_start_date'];
									$l_end_date=$gojo['la_end_date'];
									$l_total=$gojo['la_total'];
									$l_remark=$gojo['la_remark'];
									$l_added_date=$gojo['la_created_at'];
									$l_added_by=$gojo['la_added_by'];
									$l_status=$gojo['la_status'];

									if($l_start_date==$l_end_date)
									{
										$totalcount=1;
									}
									else
									{
										$datediff = strtotime($l_end_date) - strtotime($l_start_date);
										$totalcount = round($datediff / (60 * 60 * 24));
										$totalcount = $totalcount+1;
									}

									$queries_2=mysqli_query($con,"select * from new_leave_assign_mmp where l_assign_yearid='$year_select'");
									$i=1;
									while($gojpo=mysqli_fetch_assoc($queries_2))
									{
										$l_assign_id=$gojpo['l_assign_id'];
										$l_assign_yearid=$gojpo['l_assign_yearid'];
										$l_assign_e_id=$gojpo['l_assign_e_id'];
										$l_assign_type_id=$gojpo['l_assign_type_id'];
										$l_assign_count=$gojpo['l_assign_count'];
									}

									$get_leave_type=mysqli_query($con,"select * from leave_type_mmp where lt_id='$l_type'");
									while($lopwi=mysqli_fetch_assoc($get_leave_type))
									{
										$lt_name=$lopwi['lt_name'];
										$lt_code=$lopwi['lt_code'];
										$lt_desc=$lopwi['lt_desc'];
										$lt_status=$lopwi['lt_status'];
									}

									?>
									<tr>
										<td class="table-plus"><?php echo $i;?></td>
										<td><?php echo date("d-m-Y",strtotime($l_start_date));?></td>
										<td><?php echo date("d-m-Y",strtotime($l_end_date));?></td>
										<td><?php echo $totalcount;?></td>
										<td><?php echo $lt_name;?></td>
										<td>
											<?php 
											if($l_half_full_multi==1)
											{ 
												echo "Full Day";
											}
											elseif($l_half_full_multi==2)
											{
												echo "Multiple Day";
											}
											elseif($l_half_full_multi==3)
											{ 
												echo "Half Day - First Half";
											}
											elseif($l_half_full_multi==4)
											{ 
												echo "Half Day - Second Half";
											}
											else
											{
												echo "-";
											}
											?>
										</td>
										<td><?php echo $l_reason;?></td>
										<td><?php if($l_status==2){echo $l_remark;}else{echo "-";}?></td>
										<td>
											<?php 
											if($l_status==0)
											{
												?><span class="badge badge-pill badge-primary">Waiting For Approval</span><?php
											}
											elseif($l_status==1)
											{
												?><span class="badge badge-pill badge-success">Approved</span><?php
											}
											else
											{
												?><span class="badge badge-pill badge-danger">Rejected</span><?php
											}
											?>
										</td>
									</tr>
									<?php
								$i++;
								}
								?>
							</tbody>
						</table>
					</div>
					<?php
					}
					?>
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
<script>
	$(function(){
			
			<?php if ($update_ay==1){?>
				Swal.fire({
					title: 'Applied Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "leave_emp.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Oops!Unable to Apply',
					//~ text: 'Data Not Entered successfully!',
					icon: 'error'
				}).then(function() {
					// window.location = "vendor.php";
				});
				<?php
			 }
			 $update_ay=0;
			 ?>
		 });
</script>
<script>
	$(function(){
			
			<?php if ($deleted==1){?>
				Swal.fire({
					title: 'Deleted Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "leave_emp.php";
				});
			<?php }else if($deleted==2){ ?>
				
				Swal.fire({
					title: 'Oops!Data Not Entered',
					//~ text: 'Data Not Entered successfully!',
					icon: 'error'
				}).then(function() {
					// window.location = "vendor.php";
				});
				<?php
			 }
			 $deleted=0;
			 ?>
		 });
</script>
</html>
