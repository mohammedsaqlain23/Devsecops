<?php
include("config.php");
include("a_authenticate.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");

$generate_no=$_GET['generate_no'];
$idds=$_GET['empid'];

$added=0;
$deleted=0;
$update_ay=0;
if(isset($_POST['submit']))
{
	$arr_id=$_POST['arr_id'];
	$amount=$_POST['amount'];
	$month=$_POST['month'];
	$random = rand(1,9999);

		
	$info_q=mysqli_query($con,"select * from salary_mmp where s_eid='$idds' AND s_date_month='$month'");
	if(mysqli_num_rows($info_q)>0)
	{
		echo "<script>alert('Already Salary Slip Generated ....!');window.location.href='generate_salary.php?generate_no=$random&empid=$idds';</script>";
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
			//~ echo "INSERT INTO `salary_mmp` VALUES ('0','$idds','$arr_id[$i]','$month','$amount[$i]','$random','$today')";
			$insert_q=mysqli_query($con,"INSERT INTO `salary_mmp` VALUES ('0','$idds','$arr_id[$i]','$month','$amount[$i]','$random','$today')");
		}
		if($insert_q)
		{
			//~ $added=1;
			echo "<script>alert('Salary Slip Generated ....!');window.location.href='generate_salary.php?generate_no=$random&empid=$idds';</script>";
		}
		else
		{
			$added=2;
		}
	}

}

if(isset($_GET['random']) && isset($_GET['empid']) && isset($_GET['date']))
{
	$random=$_GET['random'];
	$empid=$_GET['empid'];
	$date=$_GET['date'];
	$update_q=mysqli_query($con,"delete from `salary_mmp` WHERE `s_eid`='$empid' AND s_date_month='$date'");
	if($update_q)
	{
		echo "<script>alert('Deleted Successfully ....!');window.location.href='generate_salary.php?generate_no=$random&empid=$idds';</script>";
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
									<li class="breadcrumb-item"><a href="salary.php">Salary</a></li>
									<li class="breadcrumb-item active" aria-current="page">Generate Salary</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#large-modal">Generate Salary</button>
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
									$empdi=$_GET['empid'];
									$queries=mysqli_query($con,"select * from salary_mmp where s_eid='$empdi' group by s_date_month order by s_date_month asc");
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
												<a class="btn btn-info" target="_blank" href="view_payslip.php?random=<?php echo $_GET['generate_no'];?>&empid=<?php echo $_GET['empid'];?>&date=<?php echo $s_date_month;?>&reciptno=<?php echo $s_random;?>" ><i class="icon-copy dw dw-eye"></i> View</a>
												<a class="btn btn-danger" href="generate_salary.php?random=<?php echo $_GET['generate_no'];?>&empid=<?php echo $_GET['empid'];?>&date=<?php echo $s_date_month;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="icon-copy dw dw-trash"></i> Delete</a>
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
	<div class="modal fade" id="large-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Generate Salary</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<form method="POST" action="">
					<div class="modal-body">
						<div class="col-lg-4" style="margin:0em auto;">
							<label>For the Month of : (Choose any date of the month)<span class="text-danger">*</span></label>
							<input class="form-control" title="Select Month" type="date" name="month" value="" required />
						</div>
						<div class="table-responsive">
							<table class="table table-striped">
								<thead>
									<th scope="col">Use "Others" to add (e.g.Fringe Benifits)or deduct (e.g.Loan EMI) in the salary component.</th>
									<th>Amount</th>
									<th>Earning/Deduction</th>
								</thead>
								<tbody>
									<?php
									$get_ss_q=mysqli_query($con,"select * from salary_setting_mmp where ss_eid='$idds' order by ss_sm_id ASC");
									while($hina=mysqli_fetch_assoc($get_ss_q))
									{
										$ss_id=$hina['ss_id'];
										$ss_sm_id=$hina['ss_sm_id'];
										$ss_amount=$hina['ss_amount'];
										
										$get_sm_q=mysqli_query($con,"select * from salary_master_mmp where sm_id='$ss_sm_id' order by sm_status ASC");
										while($shikamaru=mysqli_fetch_assoc($get_sm_q))
										{
											$sm_id=$shikamaru['sm_id'];
											$sm_name=$shikamaru['sm_name'];
											$sm_status=$shikamaru['sm_status'];
										}
										?>
										<tr>
											<td scope="row"><?php echo $sm_name;?></td>
											<td><input type="hidden" name="arr_id[]" value="<?php echo $ss_id;?>">
												<input type="number" name="amount[]" class="form-control" value="<?php echo $ss_amount;?>">
											</td>
											<td><?php if($sm_status==1){ echo "Earning"; } else { echo "Deduction";}?></td>
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>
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
					title: 'Salary Generated Successfully',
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
