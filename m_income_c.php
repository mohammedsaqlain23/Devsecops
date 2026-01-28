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
	$ih_name=$_POST['ih_name'];
	$insert_q=mysqli_query($con,"insert into income_head_mmp values ('0','$ih_name','1','$today')");
	if($insert_q)
	{
		$added=1;
	}
	else
	{
		$added=2;
	}
}

if(isset($_POST['update']))
{
	$update_ih_name=$_POST['update_ih_name'];
	$update_ih_id=$_POST['update_ih_id'];
	$insert_q=mysqli_query($con,"UPDATE `income_head_mmp` SET `ih_name`='$update_ih_name' WHERE `ih_id`='$update_ih_id'");
	if($insert_q)
	{
		$update_ay=1;
	}
	else
	{
		$update_ay=3;
	}
}


if(isset($_GET['id']) && isset($_GET['status']))
{
	$id=$_GET['id'];
	$status=$_GET['status'];
	$update_q=mysqli_query($con,"UPDATE `income_head_mmp` SET `ih_status`='$status' WHERE `ih_id`='$id'");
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
	$update_q=mysqli_query($con,"DELETE FROM `income_head_mmp` WHERE `ih_id`='$delete'");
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
	<title>HRMS | Masters - Income Category</title>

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
								<h4>Masters - Income Category</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Income Category</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Income Category</button>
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
									<th>Category Name</th>
									<th>Status</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$queries=mysqli_query($con,"select * from income_head_mmp order by ih_id desc");
								$i=1;
								while($gojo=mysqli_fetch_assoc($queries))
								{
									$ih_id=$gojo['ih_id'];
									$ih_name=$gojo['ih_name'];
									$ih_status=$gojo['ih_status'];
									$ih_createdat=$gojo['ih_createdat'];
								?>
								<tr>
									<td class="table-plus"><?php echo $i;?></td>
									<td><?php echo $ih_name;?></td>
									<td><?php
									if($ih_status==1)
									{
										?><span class="badge badge-pill badge-success">Active</span><?php
									}
									elseif($ih_status==2)
									{
										?><span class="badge badge-pill badge-danger">In-Active</span><?php
									}
									else
									{
										?><span>-</span><?php
									}
									?>
									</td>
									<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<a class="dropdown-item" href="javascript:(0)" data-id="<?php echo $ih_id; ?>" onclick='<?php echo "hodi(\"$ih_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-edit2" aria-hidden="true"></i> Edit</a>
												<?php
												if($ih_status==1)
												{
													?><a class="dropdown-item" href="m_income_c.php?id=<?php echo $ih_id; ?>&status=2" onclick="return confirm('Are You Sure Want To In-Active..!')"><i class="icon-copy fa fa-eye-slash" aria-hidden="true"></i> In-Active</a><?php
												}
												else
												{
													?><a class="dropdown-item" href="m_income_c.php?id=<?php echo $ih_id; ?>&status=1" onclick="return confirm('Are You Sure Want To Active..!')"><i class="dw dw-eye"></i> Active</a><?php
												}
												?>
												<a class="dropdown-item" href="m_income_c.php?delete=<?php echo $ih_id;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="dw dw-delete-3"></i> Delete</a>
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
					<h4 class="modal-title" id="myLargeModalLabel">Income Category</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<form method="POST" action="">
					<div class="modal-body">
						<div class="form-group">
							<label>Category Name<span class="text-danger">*</span></label>
							<input class="form-control" type="text" name="ih_name" placeholder="Enter Category Name">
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
					<h4 class="modal-title" id="myLargeModalLabel">Income Category</h4>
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
					window.location = "m_income_c.php";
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
					window.location = "m_income_c.php";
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
					window.location = "m_income_c.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "m_income_c.php";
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
            url : 'edit_income_c.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}
</script>
</html>
