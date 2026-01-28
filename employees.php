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
	<title>HRMS | Employees Details - Employees</title>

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
								<h4>Employees Details - Employees</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Employees</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Employees</button>
						</div>
					</div>
				</div>
				<!-- Export Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">
						<h4 class="text-blue h4"></h4>
					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Profile</th>
									<th>Employee ID</th>
									<th>Name</th>
									<th>Satus</th>
									<th>Department</th>
									<th>Employee Type</th>
									<th>Mobile</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$shuffles = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz'; 
								$queries=mysqli_query($con,"select * from employees_mmp order by emp_eid asc");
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

									$dept_tablename = "department_type_mmp";$idfieldname = "dept_id";$fetchfield = "dept_name";$idfieldvalue = $emp_dept_id;
									$Dept_name = idtoname($dept_tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);

									$emp_type_tablename = "employee_type_mmp";$idfieldname = "et_id";$fetchfield = "et_name";$idfieldvalue = $emp_type_id;
									$emp_type_name = idtoname($emp_type_tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);
								?>
								<tr>
									<td class="table-plus"><?php echo $i;?></td>
									<td>
										<?php
										if(empty($emp_profile_photo))
										{
											?><img src="emp_profiles/no_image.jpg" width="70" height="70" style="border-radius:5%;"></td><?php
										}
										else
										{
											?><img src="emp_profiles/<?php echo $emp_profile_photo;?>" width="70" height="70" style="border-radius:5%;"></td><?php
										}
										?>
									<td><a class="btn btn-link" href="edit_employees.php?random=<?php echo $random;?>&id=<?php echo $emp_id;?>"><?php echo $emp_eid;?></a></td>
									<td><?php echo $emp_name;?></td>
									<td><?php
									if($emp_status==1)
									{
										?><span class="badge badge-pill badge-success">Active</span><?php
									}
									elseif($emp_status==2)
									{
										?><span class="badge badge-pill badge-primary">In-Active</span><?php
									}
									elseif($emp_status==3)
									{
										?><span class="badge badge-pill badge-warning">Notive Period</span><?php
									}
									elseif($emp_status==4)
									{
										?><span class="badge badge-pill badge-danger">Relieved</span><?php
									}
									elseif($emp_status==5)
									{
										?><span class="badge badge-pill badge-info">Account Disabled</span><?php
									}
									else
									{
										?><span>-</span><?php
									}
									?>
									</td>
									<td><?php if(empty($emp_dept_id)){ echo "NA"; } else { echo $Dept_name; }?></td>
									<td><?php if(empty($emp_type_id)){ echo "NA"; } else { echo $emp_type_name;}?></td>
									<td><?php if(empty($emp_mobile)){ echo "NA"; } else { echo $emp_mobile; }?></td>
									<!--<td><?php 
									if($emp_created_by=="1")
									{
										echo "Super_Admin";
									}
									elseif($emp_created_by=="2")
									{
										echo "Admin";
									}
									elseif($emp_created_by=="3")
									{
										echo "User";
									}
									else
									{
										echo "NA";
									}
									?></td>-->
									<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<a class="dropdown-item" href="edit_employees.php?random=<?php echo $random;?>&id=<?php echo $emp_id;?>"><i class="dw dw-edit2"></i> Edit</a>
												<?php
												if($emp_status==1)
												{
													?><a class="dropdown-item" href="employees.php?id=<?php echo $emp_id; ?>&status=2" onclick="return confirm('Are You Sure Want To In-Active..!')"><i class="icon-copy dw dw-hide"></i> In-Active</a>
													<a class="dropdown-item" href="employees.php?id=<?php echo $emp_id; ?>&status=3" onclick="return confirm('Are You Sure Want To Do Notice Period..!')"><i class="icon-copy dw dw-clipboard1"></i> Notice Period</a><?php
												}
												else
												{
													?><a class="dropdown-item" href="employees.php?id=<?php echo $emp_id; ?>&status=1" onclick="return confirm('Are You Sure Want To Active..!')"><i class="dw dw-eye"></i> Active</a><?php
												}
												if($emp_status==3)
												{
													?><a class="dropdown-item" href="employees.php?id=<?php echo $emp_id; ?>&status=4" onclick="return confirm('Are You Sure Want To Releived....!')"><i class="icon-copy dw dw-logout1"></i> Releived</a><?php
												}
												?>
												<a class="dropdown-item" href="employees.php?delete=<?php echo $emp_id;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="dw dw-delete-3"></i> Disable</a>
											</div>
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

	<!-- ADD MODAL-->
	<div class="modal fade" id="small-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-sm modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Employee Details</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<form method="POST" action="">
					<div class="modal-body">
						<div class="form-group">
							<label>Employee ID<span class="text-danger">*</span></label>
							<input class="form-control" type="text" name="emp_eid" placeholder="Enter Employee ID">
						</div>
						<div class="form-group">
							<label>Employee Name<span class="text-danger">*</span></label>
							<input class="form-control" type="text" name="emp_name" placeholder="Enter Employee Name">
						</div>
						<div class="form-group">
							<label>Employee Email<span class="text-danger">*</span></label>
							<input class="form-control" type="text" name="emp_email" placeholder="Enter Employee Email">
						</div>
						<div class="form-group">
							<label>Employee Password<span class="text-danger">*</span></label>
							<input class="form-control" type="text" name="emp_password" placeholder="Enter Employee Password">
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" name="submit" class="btn btn-primary">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- EDIT MODAL-->
	<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-sm modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Employee Details</h4>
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
	<script src="vendors/scripts/datatable-setting.js"></script>
	
	<!-- Sweetalert 2 -->
	<script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
	<script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>
</body>

<script>
	$(function(){
			
			<?php if ($added==1){?>
				Swal.fire({
					title: 'Created Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "employees.php";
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
					window.location = "employees.php";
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
					window.location = "employees.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "employees.php";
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
            url : 'edit_employees.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}
</script>
</html>
