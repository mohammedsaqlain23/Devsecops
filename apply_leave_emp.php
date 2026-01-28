<?php
include("config.php");
include("a_authenticate.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");
$whoami = $_SESSION['SESS_WHO'];



$added=0;
$deleted=0;
$update_ay=0;

if(isset($_POST['apply_leave']))
{

    //~ $emp_id=$_POST['emp_id'];
    $leave_type=$_POST['leave_type'];
    $note=$_POST['leave_reason'];
    $duration=$_POST['duration'];
    //~ $note=mysqli_real_escape_string($con,$_POST['note']);
    
    if($duration==1)
    {
		$s_date = $_POST['s_date'];
		$e_date = $_POST['s_date'];
		$totalcount = 1;
	}
    if($duration==2)
    {
		$s_date = $_POST['s_date'];
		$e_date = $_POST['e_date'];
		$datediff = strtotime($e_date) - strtotime($s_date);
		$totalcount = round($datediff / (60 * 60 * 24));
		$totalcount = $totalcount+1;
	}
    if(($duration==3) || ($duration==4))
    {
		$s_date = $_POST['s_date'];
		$e_date = $_POST['s_date'];
		$totalcount = 0.5;
	}

	$check_year=mysqli_query($con,"select * from new_leave_year where l_empid='$cid'");
	while($cy=mysqli_fetch_assoc($check_year))
	{
		$l_year_id=$cy['l_year_id'];
	}

	$checking_leaves=mysqli_query($con,"select * from new_leave_assign_mmp where l_assign_type_id='$leave_type' and l_assign_yearid='$l_year_id' and l_assign_e_id='$cid'");
	while($cl=mysqli_fetch_assoc($checking_leaves))
	{
		$total_assigned_leaves=$cl['l_assign_count'];
	}

	$total_leaves_used=0;
	$checking_leaves_applied=mysqli_query($con,"select * from leave_applied_mmp where la_type_id='$leave_type' and la_emp_id='$cid' and la_year_id='$l_year_id'");
	while($cl_a=mysqli_fetch_assoc($checking_leaves_applied))
	{
		$count_leaves=$cl_a['la_total'];
		$total_leaves_used=$total_leaves_used+$count_leaves;
	}

	$balance_leaves=$total_assigned_leaves-$total_leaves_used;

	if($s_date!="0000-00-00")
	{
		//~ echo $balance_leaves.">0) && (".$totalcount."<=".$balance_leaves;
					//~ exit();
		if(($balance_leaves>0) && ($totalcount<=$balance_leaves))
		{
			
			if($duration<3)
			{
				
				if($balance_leaves==(0.5))
				{
					
					?><script>alert("You have only half day leave balance in this leave type, Apply for half day");window.location = "apply_leave_emp.php";</script><?php
				}
				else
				{
					$insertleave = mysqli_query($con,"INSERT INTO `leave_applied_mmp`(`la_id`, `la_year_id`, `la_type_id`, `la_emp_id`, `la_reason`, `la_half_full_multi`, 
					`la_start_date`, `la_end_date`, `la_total`, `la_remark`, `la_added_by`, `la_status`, `la_created_at`) VALUES ('0','$l_year_id','$leave_type','$cid',
					'$note','$duration','$s_date','$e_date','$totalcount','','2','0','$today')");
					if($insertleave)
					{
						?><script>alert("Applied Successfully");window.location = "apply_leave_emp.php";</script><?php
					}
					else
					{
						?><script>alert("Error!!");window.location = "apply_leave_emp.php";</script><?php
					}
				}
			}
			else
			{
				
				$insertleave = mysqli_query($con,"INSERT INTO `leave_applied_mmp`(`la_id`, `la_year_id`, `la_type_id`, `la_emp_id`, `la_reason`, `la_half_full_multi`, 
					`la_start_date`, `la_end_date`, `la_total`, `la_remark`, `la_added_by`, `la_status`, `la_created_at`) VALUES ('0','$l_year_id','$leave_type','$cid',
					'$note','$duration','$s_date','$e_date','$totalcount','','2','0','$today')");
				if($insertleave)
				{
					?><script>alert("Applied Successfully");window.location = "apply_leave_emp.php";</script><?php
				}
				else
				{
					?><script>alert("Error!!");window.location = "apply_leave_emp.php";</script><?php
				}
			}
		}
		else
		{
			?><script>alert("You have balance of <?php echo $balance; ?> Leaves. You have consumed all leaves of this type or balance is less than the days you are trying to apply!! Try with another Leave type");window.location = "apply_leave_emp.php";</script><?php
		}
	}
	else
	{
		?><script>alert("Date is Wrong!! Try Again Later with proper dates.");window.location = "apply_leave_emp.php";</script><?php
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Leave Management - Apply Leave</title>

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
								<h4>Leave Management - Apply Leave</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Apply Leave</li>
								</ol>
							</nav>
						</div>
					</div>
				</div>
				<div class="pd-20 card-box mb-30">
						<form method="POST" action="" enctype="multipart/form-data">
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Leave Type<span class="text-danger">*</span></label>
								<div class="col-sm-12 col-md-10">
									<select class="custom-select col-12" name="leave_type" required>
										<option selected="">Select Type</option>
										<?php
										$leaves=mysqli_query($con, "select * from leave_type_mmp order by lt_name");
										while($leave_fetch=mysqli_fetch_assoc($leaves))
										{
											?><option value="<?php echo $leave_fetch['lt_id'];?>"><?Php echo $leave_fetch['lt_name']." (".$leave_fetch['lt_code'].")";?></option><?php
										}
										?>
									</select>
								</div>
							</div>
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Reason for leave<span class="text-danger">*</span></label>
								<div class="col-sm-12 col-md-10">
									<input class="form-control" name="leave_reason" type="text" placeholder="Type Your Reason" required>
								</div>
							</div>
							<div class="form-group row">
								<label class="col-sm-12 col-md-2 col-form-label">Leave Duration<span class="text-danger">*</span></label>
								<div class="col-sm-3 col-md-3">
									<select class="custom-select2 col-12" id="duration" name="duration" required>
										<option value="">Select Leave Duration</option>
										<option value="1">Single Day</option>
										<option value="2">Multi Day</option>
										<option value="3">Half Day - First Half</option>
										<option value="4">Half Day - Second Half</option>
									</select>
								</div>
								<div id="aj-return"></div>
							</div>
							
							<button class="btn btn-primary" name="apply_leave" type="submit">Submit</button>
						</form>
				</div>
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
			
			<?php if ($added==1){?>
				Swal.fire({
					title: 'Created Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "m_department.php";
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
					window.location = "m_department.php";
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
					window.location = "m_department.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "m_department.php";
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
            url : 'edit_m_department.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}

  
</script>
<script>
$(document).ready(function(){
	$("#duration").on("change",function(){
				var id = $(this).val();
				//~ alert(id);
				$.ajax({
					url: 'leave_info.php',
					type: 'POST',
					data: {d_id: id},
					dataType: 'json',
					success: function(data){

            $('#aj-return').html(data.str);

					}
				});
			});
		});
</script>
</html>
