<?php
include("config.php");
include("a_authenticate.php");
include("idtoname.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");
$only_date = date("Y-m-d");


$added=0;
$deleted=0;
$update_ay=0;
if(isset($_POST['submit']))
{
	$emp_eid=$_POST['emp_eid'];
	$emp_name=$_POST['emp_name'];
	$emp_email=$_POST['emp_email'];
	$emp_password=$_POST['emp_password'];
	//~ echo "INSERT INTO `employees_mmp`(`emp_id`, `emp_dept_id`, `emp_type_id`, `emp_eid`, `emp_name`, `emp_gender`, `emp_email`, `emp_password`, `emp_mobile`, 
	//~ `emp_dob`, `emp_fathername`, `emp_mothername`, `emp_address`, `emp_city`, `emp_state`, `emp_country`, `emp_designation`, `emp_pan`, `emp_pf`, `emp_doj`, `emp_aadhaar`, 
	//~ `emp_esic_no`, `emp_emergency_no`, `emp_bank_name`, `emp_bank_acc_no`, `emp_bank_branch`, `emp_bank_ifsc_code`, `emp_device_id`, `emp_profile_photo`, `emp_wrong_pass_count`, 
	//~ `emp_status`, `emp_created_by`, `emp_created_at`) VALUES ('0','0','0','$emp_eid','$emp_name','0','$emp_email','$emp_password','','$only_date','','','','','','','','','','$only_date','','','','','','','','','','0','1','1','$today')";
	//~ exit();
	$insert_q=mysqli_query($con,"INSERT INTO `employees_mmp`(`emp_id`, `emp_dept_id`, `emp_type_id`, `emp_eid`, `emp_name`, `emp_gender`, `emp_email`, `emp_password`, `emp_mobile`, 
	`emp_dob`, `emp_fathername`, `emp_mothername`, `emp_address`, `emp_city`, `emp_state`, `emp_country`, `emp_designation`, `emp_pan`, `emp_pf`, `emp_doj`, `emp_aadhaar`, 
	`emp_esic_no`, `emp_emergency_no`, `emp_bank_name`, `emp_bank_acc_no`, `emp_bank_branch`, `emp_bank_ifsc_code`, `emp_device_id`, `emp_profile_photo`, `emp_wrong_pass_count`, 
	`emp_status`, `emp_created_by`, `emp_created_at`) VALUES ('0','0','0','$emp_eid','$emp_name','0','$emp_email','$emp_password','','$only_date','','','','','','','','','','$only_date','','','','','','','','','','0','1','1','$today')");
	if($insert_q)
	{
		$added=1;
	}
	else
	{
		$added=2;
	}
}

$l_year_id=0;
if(isset($_POST['update']))
{
	$emp_id=$_POST['emp_id'];
	$year=$_POST['year'];
	$from_date=$_POST['from_date'];
	$to_date=$_POST['to_date'];
	$lt_id=$_POST['lt_id'];
	$leave_value=$_POST['leave_value'];
	$get_info=mysqli_query($con,"select count(*) as counting from leave_type_mmp where lt_status='1' order by lt_id ASC");
	while($kok=mysqli_fetch_assoc($get_info))
	{
		$counts=$kok['counting'];
	}
	$select_user=mysqli_query($con,"DELETE FROM `new_leave_assign_mmp` WHERE l_assign_e_id='$emp_id'");
	$delete_yearof_user=mysqli_query($con,"DELETE FROM `new_leave_year` WHERE l_empid='$emp_id'");
	$delete_yearof_user=mysqli_query($con,"DELETE FROM `leave_applied_mmp` WHERE la_emp_id='$emp_id'");
	$insert_year=mysqli_query($con,"insert into new_leave_year values ('0','$year','$from_date','$to_date','$emp_id')");
	//~ echo "select * from new_leave_year where l_year_name='$year'";
	//~ exit();
	$get_year_info=mysqli_query($con,"select * from new_leave_year where l_year_name='$year'");
	if(mysqli_num_rows($get_year_info)>0)
	{
		while($popo=mysqli_fetch_assoc($get_year_info))
		{
			$l_year_id=$popo['l_year_id'];
		}
		for($i=0;$i<$counts;$i++)
		{
			$inser_q=mysqli_query($con,"insert into new_leave_assign_mmp values('0','$l_year_id','$emp_id','$lt_id[$i]','$leave_value[$i]')");
		}
		if($inser_q)
		{
			$update_ay=1;
		}
		else
		{
			$update_ay=2;
		}
	}
	
}
if(isset($_GET['id']) && isset($_GET['status']))
{
	$id=$_GET['id'];
	$status=$_GET['status'];
	$update_q=mysqli_query($con,"UPDATE `employees_mmp` SET `emp_status`='$status' WHERE `emp_id`='$id'");
	if($update_q)
	{
		$update_ay=2;
	}
	else
	{
		$update_ay=3;
	}
}

if(isset($_GET['delete']))
{
	$delete=$_GET['delete'];
	$update_q=mysqli_query($con,"UPDATE `employees_mmp` SET `emp_status`='5' WHERE `emp_id`='$delete'");
	if($update_q)
	{
		$deleted=1;
	}
	else
	{
		$deleted=2;
	}
}


?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Employees Details - Leaves</title>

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
								<h4>Employees Details - Leaves</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Leaves</li>
								</ol>
							</nav>
						</div>
						<!--<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Leaves</button>
						</div>-->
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
									<th>Emp ID</th>
									<th>Employee Name</th>
									<th></th>
									<th>Leave Request</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$shuffles = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
								$queries=mysqli_query($con,"select * from employees_mmp where emp_status='1' order by emp_eid asc");
								$i=1;
								$random=str_shuffle($shuffles);
								while($gojo=mysqli_fetch_assoc($queries))
								{
									$emp_id=$gojo['emp_id'];
									$emp_dept_id=$gojo['emp_dept_id'];
									$emp_type_id=$gojo['emp_type_id'];
									$emp_eid=$gojo['emp_eid'];
									$emp_name=$gojo['emp_name'];
									$emp_status=$gojo['emp_status'];
									$emp_profile_photo=$gojo['emp_profile_photo'];
									$emp_mobile=$gojo['emp_mobile'];
									$emp_created_by=$gojo['emp_created_by'];
									
									$leave_requests=mysqli_query($con,"select * from leave_applied_mmp where la_emp_id='$emp_id' and la_status='0'");
									$check_settings=mysqli_query($con,"select * from new_leave_assign_mmp where l_assign_e_id='$emp_id'");
									if(mysqli_num_rows($check_settings)>0)
									{
										?>
										<tr>
											<td class="table-plus"><?php echo $i;?></td>
											<td><?php echo $emp_eid;?></td>
											<td><?php echo $emp_name;?></td>
											<td>
												<div class="btn-list">
													<button class="btn btn-primary" data-id="<?php echo $emp_id; ?>" onclick='<?php echo "hodi(\"$emp_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-settings"></i> Leaves Settings</button>
													<a class="btn btn-secondary" href="leaves_details.php?generate_no=<?php echo $random;?>&empid=<?php echo $emp_id;?>"><i class="icon-copy dw dw-paper-plane1"></i> Leaves Details</a>
													
												</div>
											</td>
											<td>
												<?php if(mysqli_num_rows($leave_requests)>0)
												{
													?><span class="badge badge-pill badge-warning"><?php echo mysqli_num_rows($leave_requests);?></span><?php
												}
												else
												{
													echo "-";
												}
												?>
											</td>
										</tr>
										<?php
									}
									else
									{
										?>
										<tr>
											<td class="table-plus"><?php echo $i;?></td>
											<td><?php echo $emp_eid;?></td>
											<td><?php echo $emp_name;?></td>
											<td>
												<div class="btn-list">
													<button class="btn btn-primary" data-id="<?php echo $emp_id; ?>" onclick='<?php echo "hodi(\"$emp_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-settings"></i> Leave Settings</button>
												</div>
											</td>
											<td>-</td>
										</tr>
										<?php
									}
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

	<!-- EDIT MODAL-->
	<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Leave Settings</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div id="modal-body"></div>
			</div>
		</div>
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
			
			<?php if ($added==1){?>
				Swal.fire({
					title: 'Created Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "leaves.php";
				});
			<?php }else if($added==2){ ?>
				
				Swal.fire({
					title: 'Oops!Data Not Entered',
					//~ text: 'Data Not Entered successfully!',
					icon: 'error'
				}).then(function() {
					// window.location = "vendor.php";
				});
				<?php
			 }
			 $added=0;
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
					window.location = "leaves.php";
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
<script>
	$(function(){
			
			<?php if ($update_ay==1){?>
				Swal.fire({
					title: 'Updated Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "leaves.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "leaves.php";
				});
				<?php
			 }else if($update_ay==3){ ?>
				
				Swal.fire({
					title: 'Ooops.. Data Not Entered...!',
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
function hodi(id)
{
	//	alert(id);
		$.ajax({
            type : 'post',
            url : 'edit_settings_leaves.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}
</script>
</html>
