<?php
include("config.php");
include("a_authenticate.php");
include("idtoname.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");


$added=0;
$deleted=0;
$update_ay=0;
if(isset($_POST['submit']))
{
	$emp_id=$_POST['emp_id'];
	$arr_id=$_POST['arr_id'];
	$amount=$_POST['amount'];
	$select_q=mysqli_query($con,"select * from salary_setting_mmp where ss_eid='$emp_id'");
	if(mysqli_num_rows($select_q)>0)
	{
		// UDPATE
		$delete_q=mysqli_query($con,"delete from salary_setting_mmp where ss_eid='$emp_id'");
		$n=mysqli_query($con,"select count(*) as total from salary_master_mmp");
		while($popp=mysqli_fetch_assoc($n))
		{
			$total_count=$popp['total'];
		}
		for($i=0;$i<$total_count;$i++)
		{
			$insert_q=mysqli_query($con,"INSERT INTO `salary_setting_mmp` VALUES ('0','$emp_id','$arr_id[$i]','$amount[$i]')");
		}
		if($insert_q)
		{
			$update_ay=1;
		}
		else
		{
			$update_ay=2;
		}
	}
	else
	{
		//~ INSERT
		$n=mysqli_query($con,"select count(*) as total from salary_master_mmp");
		while($popp=mysqli_fetch_assoc($n))
		{
			$total_count=$popp['total'];
		}
		for($i=0;$i<$total_count;$i++)
		{
			$insert_q=mysqli_query($con,"INSERT INTO `salary_setting_mmp` VALUES ('0','$emp_id','$arr_id[$i]','$amount[$i]')");
		}
		if($insert_q)
		{
			$added=1;
		}
		else
		{
			$added=2;
		}
	}
}

if(isset($_GET['delete']))
{
	$delete=$_GET['delete'];
	$update_q=mysqli_query($con,"delete from `salary_master_mmp` WHERE `sm_id`='$delete'");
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
	<title>HRMS | Employees Details - Salary</title>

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
								<h4>Employees Details - Salary</h4>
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
									<th>Emp ID</th>
									<th>Employee Name</th>
									<th></th>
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
									
									$check_settings=mysqli_query($con,"select * from salary_setting_mmp where ss_eid='$emp_id'");
									if(mysqli_num_rows($check_settings)>0)
									{
										?>
										<tr>
											<td class="table-plus"><?php echo $i;?></td>
											<td><?php echo $emp_eid;?></td>
											<td><?php echo $emp_name;?></td>
											<td>
												<div class="btn-list">
													<button class="btn btn-primary" data-id="<?php echo $emp_id; ?>" onclick='<?php echo "hodi(\"$emp_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-settings"></i> Salary Settings</button>
													<a class="btn btn-secondary" href="generate_salary.php?generate_no=<?php echo $random;?>&empid=<?php echo $emp_id;?>"><i class="icon-copy dw dw-calculator"></i> Generate Salary</a>
												</div>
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
													<button class="btn btn-primary" data-id="<?php echo $emp_id; ?>" onclick='<?php echo "hodi(\"$emp_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-settings"></i> Salary Settings</button>
												</div>
											</td>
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
		<div class="modal-dialog modal-xl modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Salary Settings</h4>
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
					title: 'Salary Settings Successfully Submitted!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "salary.php";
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
					window.location = "salary.php";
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
					title: 'Salary Settings Updated Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "salary.php";
				});
			<?php }else if($update_ay==3){ ?>
				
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
            url : 'edit_salary_settings.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}
</script>
</html>
