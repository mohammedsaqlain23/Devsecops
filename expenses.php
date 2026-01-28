<?php
include("config.php");
include("a_authenticate.php");
include("idtoname.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");
$only_date = date("Y-m-d");

$start_date="";
$to_date="";

$added=0;
$deleted=0;
$update_ay=0;
if(isset($_POST['submit']))
{
	$i_name=$_POST['i_name'];
	$i_date=$_POST['i_date'];
	$i_ih_id=$_POST['i_ih_id'];
	$i_amount=$_POST['i_amount'];
	$i_payment_mode=$_POST['i_payment_mode'];
	$i_desc=$_POST['i_desc'];
	$i_year=$_POST['i_year'];
	$i_whom=$_POST['i_whom'];
	$suffle=rand(1111,9999);
	
	if($_FILES['i_attchments']['name']!="") 
	{
		$file_size = $_FILES['i_attchments']['size'];
		$file_tmp = $_FILES['i_attchments']['tmp_name'];
		$file_type = $_FILES['i_attchments']['type'];
		$filename = $_FILES["i_attchments"]["name"];
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
		$new_filename=time().".".$ext;
		//  $allowed_extensions = array( "png", "jpg", "jpeg");
		
		if(move_uploaded_file($file_tmp, "expenses_attachement/".$new_filename)) 
		{
			//~ echo "INSERT INTO `expenses_mmp`(`id`, `expense_head_id`, `reference`, `amount`, `to_whom`, `payment_mode`, `expenses_date`, `payment_status`,
			 //~ `paid_by`, `notes`, `attchments`, `year_id`, `created_at`) VALUES ('0','$i_ih_id','$suffle','$i_amount','$i_whom','$i_payment_mode','$i_date','1','$i_whom',
			 //~ '$i_desc','$new_filename','$i_year','$today')";
			 //~ exit();
			$s=mysqli_query($con,"INSERT INTO `expenses_mmp`(`id`, `expense_head_id`, `reference`, `amount`, `to_whom`, `payment_mode`, `expenses_date`, `payment_status`,
			 `paid_by`, `notes`, `attchments`, `year_id`, `created_at`) VALUES ('0','$i_ih_id','$suffle','$i_amount','$i_whom','$i_payment_mode','$i_date','2','$i_whom',
			 '$i_desc','$new_filename','$i_year','$today')");
			if($s)
			{
				$added=1;
			}
			else
			{
				$added=2;
			}
		}
	}
	else
	{
		$s=mysqli_query($con,"INSERT INTO `expenses_mmp`(`id`, `expense_head_id`, `reference`, `amount`, `to_whom`, `payment_mode`, `expenses_date`, `payment_status`,
			 `paid_by`, `notes`, `attchments`, `year_id`, `created_at`) VALUES ('0','$i_ih_id','$suffle','$i_amount','$i_whom','$i_payment_mode','$i_date','1','$i_whom',
			 '$i_desc','','$i_year','$today')");
		if($s)
		{
			$added=1;
		}
		else
		{
			$added=2;
		}
	}
}

if(isset($_POST['update']))
{
	$update_id=$_POST['update_id'];
	$i_name=$_POST['i_name'];
	$i_date=$_POST['i_date'];
	$i_ih_id=$_POST['i_ih_id'];
	$i_amount=$_POST['i_amount'];
	$i_payment_mode=$_POST['i_payment_mode'];
	$i_payment_status=$_POST['i_payment_status'];
	$i_desc=$_POST['i_desc'];
	$i_year=$_POST['i_year'];
	if($_FILES['i_attchments']['name']!="") 
	{
		$file_size = $_FILES['i_attchments']['size'];
		$file_tmp = $_FILES['i_attchments']['tmp_name'];
		$file_type = $_FILES['i_attchments']['type'];
		$filename = $_FILES["i_attchments"]["name"];
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
		$new_filename=time().".".$ext;
		//  $allowed_extensions = array( "png", "jpg", "jpeg");
		
		if(move_uploaded_file($file_tmp, "expenses_attachement/".$new_filename)) 
		{
			$s=mysqli_query($con,"UPDATE `expenses_mmp` SET `expense_head_id`='$i_ih_id',`to_whom`='$i_name',`payment_mode`='$i_payment_mode',`expenses_date`='$i_date',
			`payment_status`='$i_payment_status',`notes`='$i_desc',`attchments`='$new_filename',`year_id`='$i_year' WHERE `id`='$update_id'");
			if($s)
			{
				$update_ay=1;
			}
			else
			{
				$update_ay=2;
			}
		}
	}
	else
	{
		$s=mysqli_query($con,"UPDATE `expenses_mmp` SET `expense_head_id`='$i_ih_id',`to_whom`='$i_name',`payment_mode`='$i_payment_mode',`expenses_date`='$i_date',
		`payment_status`='$i_payment_status',`notes`='$i_desc',`year_id`='$i_year' WHERE `id`='$update_id'");		
		if($s)
		{
			$update_ay=1;
		}
		else
		{
			$update_ay=2;
		}
	}
}


if(isset($_GET['delete']))
{
	$delete=$_GET['delete'];
	//~ $update_q=mysqli_query($con,"DELETE FROM `income_mmp` WHERE `i_id`='$delete'");
	$update_q=mysqli_query($con,"UPDATE `expenses_mmp` SET `payment_status`='4' WHERE `id`='$delete'");
	if($update_q)
	{
		$deleted=1;
	}
	else
	{
		$deleted=2;
	}
}
$total_sum=0;
$paid_sum=0;
$pend_sum=0;
$cancel_sum=0;

$get_info=mysqli_query($con,"select * from expenses_mmp");
while($kol=mysqli_fetch_assoc($get_info))
{
	$gi_i_amount=$kol['amount'];
	$total_sum=$total_sum+$gi_i_amount;
}

$only_paid=mysqli_query($con,"select * from expenses_mmp where payment_status='1'");
while($klol=mysqli_fetch_assoc($only_paid))
{
	$paid=$klol['amount'];
	$paid_sum=$paid_sum+$paid;
}

$only_pending=mysqli_query($con,"select * from expenses_mmp where payment_status='2'");
while($pend=mysqli_fetch_assoc($only_pending))
{
	$pending_amount=$pend['amount'];
	$pend_sum=$pend_sum+$pending_amount;
}

$only_cancelled=mysqli_query($con,"select * from expenses_mmp where payment_status='3'");
while($cancels=mysqli_fetch_assoc($only_cancelled))
{
	$can=$cancels['amount'];
	$cancel_sum=$cancel_sum+$can;
}


if(isset($_POST['search']))
{
	$start_date=$_POST['start_date'];
	$to_date=$_POST['to_date'];
}
?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Expenses & Income - Expenses</title>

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
								<h4>Expenses & Income - Expenses</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Expenses</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Expenses</button>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xl-3 mb-30">
						<div class="card-box height-100-p widget-style1" style="background: #17a2b8;">
							<div class="d-flex flex-wrap align-items-center">
								<div class="progress-data">
									<i class="icon-copy fa fa-bank" aria-hidden="true" style="margin-left:50%;font-size:30px"></i>
								</div>
								<div class="widget-data">
									<div class="h4 mb-0"><?php echo $total_sum;?></div>
									<div class="weight-600 font-14">Total Amount</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 mb-30">
						<div class="card-box height-100-p widget-style1" style="background: #28a745;">
							<div class="d-flex flex-wrap align-items-center">
								<div class="progress-data">
									<i class="icon-copy fa fa-check-circle-o" aria-hidden="true" style="margin-left:50%;font-size:40px"></i>
								</div>
								<div class="widget-data">
									<div class="h4 mb-0"><?php echo $paid_sum;?></div>
									<div class="weight-600 font-14">Paid Amount</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 mb-30">
						<div class="card-box height-100-p widget-style1" style="background:#ffc107;">
							<div class="d-flex flex-wrap align-items-center">
								<div class="progress-data">
									<i class="icon-copy fa fa-hourglass-2" aria-hidden="true" style="margin-left:50%;font-size:40px"></i>
								</div>
								<div class="widget-data">
									<div class="h4 mb-0"><?php echo $pend_sum;?></div>
									<div class="weight-600 font-14">Pending Amount</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-xl-3 mb-30">
						<div class="card-box height-100-p widget-style1" style="background:#dc3545;">
							<div class="d-flex flex-wrap align-items-center">
								<div class="progress-data">
									<i class="icon-copy fa fa-close" aria-hidden="true" style="margin-left:50%;font-size:40px"></i>
								</div>
								<div class="widget-data">
									<div class="h4 mb-0"><?php echo $cancel_sum;?></div>
									<div class="weight-600 font-14">Cancelled Amount</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Export Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">
						<form method="POST">
							<div class="row">
								<div class="col">
									<div class="form-group">
										<label>From Date<span class="text-danger">*</span></label>
										<input class="form-control" type="date" name="start_date" value="<?php echo $start_date;?>" required>
									</div>
								</div>
								<div class="col">
									<div class="form-group">
										<label>To Date<span class="text-danger">*</span></label>
										<input class="form-control" type="date" name="to_date" value="<?php echo $to_date;?>" required>
									</div>
								</div>
								<div class="col">
									<div class="form-group" style="margin-top:10%">
										<button class="btn btn-primary" type="submit" name="search">Search</button>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>To Whom</th>
									<th>Receipt Number</th>
									<th>Amount</th>
									<th>Payment Mode</th>
									<th>Attachment</th>
									<th>Payment Status</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								if(isset($_POST['search']))
								{
									$start_date=$_POST['start_date'];
									$to_date=$_POST['to_date'];
									$queries=mysqli_query($con,"select * from expenses_mmp where expenses_date between '$start_date' AND '$to_date' order by expenses_date Asc");
									//~ echo "select * from expenses_mmp where expenses_date between $start_date AND $to_date order by expenses_date Asc";
								}
								else
								{
									$queries=mysqli_query($con,"select * from expenses_mmp where payment_status!='4' order by id desc");
								}
								$i=1;
								while($gojo=mysqli_fetch_assoc($queries))
								{
									$e_id=$gojo['id'];
									$e_h_id=$gojo['expense_head_id'];
									$e_amount=$gojo['amount'];
									$e_to_whom=$gojo['to_whom'];
									$e_payment_mode=$gojo['payment_mode'];
									$e_date=$gojo['expenses_date'];
									$e_payment_status=$gojo['payment_status'];
									$e_reference=$gojo['reference'];
									$e_paid_by=$gojo['paid_by'];
									$e_notes=$gojo['notes'];
									$e_attchments=$gojo['attchments'];
									$e_year_id=$gojo['year_id'];
									$e_created_at=$gojo['created_at'];
								?>
								<tr>
									<td class="table-plus"><?php echo $i;?></td>
									<td><?php echo $e_to_whom;?></td>
									<td><?php echo $e_reference;?></td>
									<td><?php echo $e_amount;?></td>
									<td><?php
									if($e_payment_mode==1)
									{
										?><span class="badge badge-pill badge-info">Cash</span><?php
									}
									elseif($e_payment_mode==2 || $e_payment_mode==6)
									{
										?><span class="badge badge-pill badge-info">Online/UPI</span><?php
									}
									elseif($e_payment_mode==3)
									{
										?><span class="badge badge-pill badge-info">RTGS</span><?php
									}
									elseif($e_payment_mode==4)
									{
										?><span class="badge badge-pill badge-info">NEFT</span><?php
									}
									elseif($e_payment_mode==5)
									{
										?><span class="badge badge-pill badge-info">Cheque</span><?php
									}
									else
									{
										?><span>-</span><?php
									}
									?>
									</td>
									<td>
										<?php
										if($e_attchments!="")
										{
											?><a href="expenses_attachement/<?php echo $e_attchments;?>" target="_blank"><img src="expenses_attachement/<?php echo $e_attchments;?>" style="width: 20%;border-radius: 15px;"></a><?php
										}
										else
										{
											?><img src="expenses_attachement/no_image.jpg" style="width: 20%;border-radius: 15px;"><?php
										}
										?>
									<td><?php
									if($e_payment_status==1)
									{
										?><span class="badge badge-pill badge-success">Paid</span><?php
									}
									elseif($e_payment_status==2)
									{
										?><span class="badge badge-pill badge-warning">Pending</span><?php
									}
									elseif($e_payment_status==3)
									{
										?><span class="badge badge-pill badge-danger">Cancelled</span><?php
									}
									elseif($e_payment_status==4)
									{
										?><span class="badge badge-pill badge-default">Delete</span><?php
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
												<a class="dropdown-item" href="javascript:(0)" data-id="<?php echo $e_id; ?>" onclick='<?php echo "hodi(\"$e_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-edit2" aria-hidden="true"></i> Edit</a>
												<a class="dropdown-item" href="income.php?delete=<?php echo $e_id;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="dw dw-delete-3"></i> Delete</a>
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
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Expense</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<form method="POST" action="" enctype="multipart/form-data">
					<div class="modal-body">
						<div class="row"> 
							<div class="col-md-6">
								<div class="form-group">
									<label>Expense Name<span class="text-danger">*</span></label> 
									<input class="form-control" type="text" name="i_name" placeholder="Enter Expense Name" required>
								</div>
								<div class="form-group">
									<label>Date<span class="text-danger">*</span></label>
									<input class="form-control" type="date" name="i_date" required>
								</div>
								<div class="form-group">
									<label>Attachment</label>
									<input class="form-control" type="file" name="i_attchments" >
								</div>
								<div class="form-group">
									<label>Year<span class="text-danger">*</span></label>
									<input class="form-control" type="text" name="i_year" required placeholder="2025">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Select Expenses Type<span class="text-danger">*</span></label>
									<select class="form-control select2" name="i_ih_id" required>
										<option>Select Expenses Type</option>
										<?php
										$income_q=mysqli_query($con,"select * from expenses_master_mmp");
										while($pooo=mysqli_fetch_assoc($income_q))
										{
											$ih_id=$pooo['u_id'];
											$ih_name=$pooo['u_name'];
											?>
											<option value="<?php echo $ih_id;?>"><?php echo $ih_name;?></option>
											<?php
										}
										?>
									</select>
								</div>
								<div class="form-group">
									<label>Amount<span class="text-danger">*</span></label>
									<input class="form-control" type="number" name="i_amount" placeholder="Enter Amount" required>
								</div>
								<div class="form-group">
									<label>Payment Mode<span class="text-danger">*</span></label>
									<select class="form-control select2" name="i_payment_mode" required>
										<option>Select Payment Mode</option>
										<option value="1">Cash</option>
										<option value="2">Online</option>
										<option value="3">RTGS</option>
										<option value="4">NEFT</option>
										<option value="5">Cheque</option>
										<option value="6">UPI</option>
									</select>
								</div>
								<div class="form-group">
									<label>To Whom<span class="text-danger">*</span></label>
									<input class="form-control" type="text" name="i_whom" placeholder="Enter Purchaser Name" required>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label>Description</label>
							<textarea class="form-control" name="i_desc"></textarea>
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
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Update Expenses</h4>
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
					window.location = "expenses.php";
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
					window.location = "expenses.php";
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
					window.location = "expenses.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "expenses.php";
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
            url : 'edit_expenses.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}
</script>
</html>
