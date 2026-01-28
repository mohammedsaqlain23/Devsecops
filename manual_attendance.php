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

if(isset($_POST['search_date']))
{
  $get_date = $_POST['month'];
}

if(isset($_POST['submit']))
{
	$stuids = $_POST['emp_ids'];
	$thedate = $_POST['thedate'];

	$delete_attendance= mysqli_query($con,"delete from attendance_p_a_mmp where a_date = '$thedate'");
	$actualstudents = array();
	$getallstuds = mysqli_query($con,"select * from employees_mmp where emp_status='1'");
	if(mysqli_num_rows($getallstuds)>0)
	{
		while($getchj = mysqli_fetch_assoc($getallstuds))
		{
			$actualstudents[] = $getchj['emp_id'];
		}
		
		foreach($actualstudents as $Key)
		{
			if(in_array($Key,$stuids))
			{
				//~ echo "insert into attendance_p_a_mmp values ('0','$Key','$thedate','1')";
				
				$getallstuds = mysqli_query($con,"insert into attendance_p_a_mmp values ('0','$Key','$thedate','0')");
			}
			else
			{
				//$getallstuds = mysqli_query($con,"insert into attendance_p_a values ('0','$Key','$thedate','1')");
			}
			
		}
		$added=1;
	}
}

?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Attendace - Manual Attendance</title>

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
								<h4>Attendace - Manual Attendance</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Manual Attendance</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Attendace</button>
						</div>
					</div>
				</div>
				<!-- Export Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">
						<form class="form-inline" method="post" action="" style="justify-content: center;">
							<div class="row" >
								<div class="col">
									<div class="form-group">
										<input type="month" id="select_date" name="month" class="form-control" value="<?php echo "Month-year"; ?>" required/>
									</div>
								</div>
								<button  name="search_date" type="submit" class="btn btn-primary">Search</button>
							</div>
						</form>
					</div>
					<div class="pb-20">
						<div class="table-responsive">
							<table class="table">
								<thead>
									<th>Sl.no</th>
									<th>Profile</th>
									<th>Name</th>
									<?php
									  if(isset($_POST['search_date'])){
												$get_date = $_POST['month'];
											  $var = explode('-', $get_date);
											  // print_r($var);
											  $year = $var[0];
											  $month =$var[1];
											  $query = "SELECT DAY(date) AS day
											  FROM (
												SELECT DATE_ADD(DATE_FORMAT(CONCAT(year, '-', month, '-01'), '%Y-%m-%d'), INTERVAL num DAY) AS date
												FROM (
												  SELECT 0 AS num UNION SELECT 1 UNION SELECT 2 UNION SELECT 3
												  UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7
												  UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11
												  UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 UNION SELECT 15
												  UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19
												  UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23
												  UNION SELECT 24 UNION SELECT 25 UNION SELECT 26 UNION SELECT 27
												  UNION SELECT 28 UNION SELECT 29 UNION SELECT 30 UNION SELECT 31
												) days
												JOIN (
												  SELECT $year AS year, $month AS month
												) month
												ON days.num < DAY(LAST_DAY(CONCAT(year, '-', month, '-01')))
											  ) calendar;";
											  $res = mysqli_query($con,$query);
											  $cnt=mysqli_num_rows($res);
											if ($cnt > 0) {
												while ($row = mysqli_fetch_assoc($res)) {
												  echo "<th>".$row['day']."</th>";
												}
											}
									  }else{
												// echo $cur = date("Y-m-d");
												// $year = intval(date($cur,"Y"));
												// $month =intval(date($cur,"m");
												$now = new \DateTime('now');
												$month = $now->format('m');
												$year = $now->format('Y');

											  $query = "SELECT DAY(date) AS day
											  FROM (
												SELECT DATE_ADD(DATE_FORMAT(CONCAT(year, '-', month, '-01'), '%Y-%m-%d'), INTERVAL num DAY) AS date
												FROM (
												  SELECT 0 AS num UNION SELECT 1 UNION SELECT 2 UNION SELECT 3
												  UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7
												  UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11
												  UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 UNION SELECT 15
												  UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19
												  UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23
												  UNION SELECT 24 UNION SELECT 25 UNION SELECT 26 UNION SELECT 27
												  UNION SELECT 28 UNION SELECT 29 UNION SELECT 30 UNION SELECT 31
												) days
												JOIN (
												  SELECT $year AS year, $month AS month
												) month
												ON days.num < DAY(LAST_DAY(CONCAT(year, '-', month, '-01')))
											  ) calendar;";
											  $res = mysqli_query($con,$query);
											  $cnt=mysqli_num_rows($res);
											if ($cnt > 0) {
												while ($row = mysqli_fetch_assoc($res)) {
												  echo "<th>".$row['day']."</th>";
												}
											}
									  }
								  ?>
								</thead>
								<tbody>
									<?php
									  $query1 = "select *,emp_name from employees_mmp where emp_status='1' ORDER by emp_id ASC";
									  $res1 = mysqli_query($con,$query1);
									  $cnt1=mysqli_num_rows($res1);
									  $i=1;
									if ($cnt1 > 0) 
									{
										while ($row1 = mysqli_fetch_assoc($res1)) 
										{
										  $id=$row1['emp_id'];
										  $pr=$row1['emp_profile_photo'];
										  echo "<tr data-widget='expandable-table' aria-expanded='false'>";
										  // echo "<td>".$row1['e_id']."</td>";
										  ?>
										  <td><?php echo $i;?></td>
											<?php
											if($pr!="null")
											{
													if (file_exists("emp_profiles/$pr")) 
													{
														?>
															<td><img src="emp_profiles/<?php echo $pr; ?>" style="border-radius:50px;width:50%;"></td>
															<td>
																<a href="#" hidden><?php echo $row1['emp_id']; ?></a>
																<a><?php echo $row1['emp_name']; ?></a>
															</td>
														<?php
													}
													else
													{
														?>
														<td><img src="emp_profiles/no_image.jpg" style="border-radius:50px;width:30%;"></td>
														<td>
															<a href="#" hidden><?php echo $row1['emp_id']; ?></a>
															<a><?php echo $row1['emp_name']; ?></a>
														</td>
														<?php
														}
											}
											else
											{
											  ?>
												<h2 class="table-avatar">
													<a href="" class="avatar avatar-sm me-2" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Click Here To View Detail" ><img src="./profile-image/default.jpg" class="avatar-img rounded-circle" alt="User Image"></a>
												</h2>
											
											<?php
											}
										  ?>
											<?php
										  //~ echo "<td>".$row1['e_name']."</td>";
										  // echo"<td>-</td>";
										  // echo "</tr>";
										  if(isset($_POST['search_date'])){
											  $get_date = $_POST['month'];
											  $var = explode('-', $get_date);
											  // print_r($var);
											  $year = $var[0];
											  $month =$var[1];
											  $query = "SELECT date AS day
											  FROM (
												SELECT DATE_ADD(DATE_FORMAT(CONCAT(year, '-', month, '-01'), '%Y-%m-%d'), INTERVAL num DAY) AS date
												FROM (
												  SELECT 0 AS num UNION SELECT 1 UNION SELECT 2 UNION SELECT 3
												  UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7
												  UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11
												  UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 UNION SELECT 15
												  UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19
												  UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23
												  UNION SELECT 24 UNION SELECT 25 UNION SELECT 26 UNION SELECT 27
												  UNION SELECT 28 UNION SELECT 29 UNION SELECT 30 UNION SELECT 31
												) days
												JOIN (
												  SELECT $year AS year, $month AS month
												) month
												ON days.num < DAY(LAST_DAY(CONCAT(year, '-', month, '-01')))
											  ) calendar;";
											  $res = mysqli_query($con,$query);
											  $cnt=mysqli_num_rows($res);
											if ($cnt > 0) {
												while ($row = mysqli_fetch_assoc($res)) {

													  $day=$row['day'];
													  $chck ="SELECT a_date fROM `attendance_p_a_mmp` WHERE a_e_id='$id' and a_date ='$day'  GROUP by a_date;";
													  $ul = mysqli_query($con,$chck);
													  $get=mysqli_num_rows($ul);
													  $p="<span style=\"color:green;font-weight:bold;\">P</span>";
													  $a="<span style=\"color:red;\">A</span>";
													  if($day > $only_date){
														echo "<td>-</td>";

													  }else{
														if ($get > 0) {
														  echo "<td>".$p."</td>";
														}else{
														  echo "<td class='text-danger'>".$a."</td>";
														}
													  }
												}
											}
										}else{
												$now = new \DateTime('now');
												$month = $now->format('m');
												$year = $now->format('Y');

											  $query = "SELECT date AS day
											  FROM (
												SELECT DATE_ADD(DATE_FORMAT(CONCAT(year, '-', month, '-01'), '%Y-%m-%d'), INTERVAL num DAY) AS date
												FROM (
												  SELECT 0 AS num UNION SELECT 1 UNION SELECT 2 UNION SELECT 3
												  UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7
												  UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11
												  UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 UNION SELECT 15
												  UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19
												  UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23
												  UNION SELECT 24 UNION SELECT 25 UNION SELECT 26 UNION SELECT 27
												  UNION SELECT 28 UNION SELECT 29 UNION SELECT 30 UNION SELECT 31
												) days
												JOIN (
												  SELECT $year AS year, $month AS month
												) month
												ON days.num < DAY(LAST_DAY(CONCAT(year, '-', month, '-01')))
											  ) calendar;";
											  $res = mysqli_query($con,$query);
											  $cnt=mysqli_num_rows($res);
											if ($cnt > 0) {
												while ($row = mysqli_fetch_assoc($res)) {

													  $day=$row['day'];
													  $chck ="SELECT a_date fROM `attendance_p_a_mmp` WHERE a_e_id='$id' and a_date ='$day' GROUP by a_date;";
													  $ul = mysqli_query($con,$chck);
													  $get=mysqli_num_rows($ul);

													  $p="<span style=\"color:green;font-weight:bold;\">P</span>";
													  $a="<span style=\"color:red;\">A</span>";

													  if($day > $only_date){
														echo "<td>-</td>";

													  }else{
														if ($get > 0) {
														  echo "<td>".$p."</td>";
														}else{
														  echo "<td class='text-danger'>".$a."</td>";
														}
													  }

												}
											}

									 }
									 echo "</tr>";
										$i++;
										}
									}
								  ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<!-- Export Datatable End -->
			</div>
			<?php include("includes/footer.php");?>
		</div>

	<!-- ADD MODAL-->
	<div class="modal fade" id="small-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Employee Details</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<form method="POST" action="">
					<div class="modal-body">
						<div class="form-group" style="#border:1px solid red;text-align:center;width="50%"">
							<input type="date" name="thedate" required /><span class="text-danger">*</span>
						</div>
						<table class="table nowrap">
							<thead>
								<tr>
									<th></th>
									<th>Name</th>
									<th>Emp_ID</th>
									<th>Department</th>
									<th>Position</th>
									<th>Employee Type</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$info_emp_q=mysqli_query($con,"select * from employees_mmp where emp_status='1' order by emp_id ASC");
								while($pio=mysqli_fetch_assoc($info_emp_q))
								{
									$emp_id=$pio['emp_id'];
									$emp_dept_id=$pio['emp_dept_id'];
									$emp_type_id=$pio['emp_type_id'];
									$emp_eid=$pio['emp_eid'];
									$emp_name=$pio['emp_name'];
									$emp_designation=$pio['emp_designation'];
									
									$dept_tablename = "department_type_mmp";$idfieldname = "dept_id";$fetchfield = "dept_name";$idfieldvalue = $emp_dept_id;
									$Dept_name = idtoname($dept_tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);

									$emp_type_tablename = "employee_type_mmp";$idfieldname = "et_id";$fetchfield = "et_name";$idfieldvalue = $emp_type_id;
									$emp_type_name = idtoname($emp_type_tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);
								?>
								<tr>
									<td>
									<div class="dt-checkbox">
											<input type="checkbox" name="emp_ids[]" value="<?php echo $emp_id;?>" id="example-select-all" checked>
											<span class="dt-checkbox-label"></span>
										</div>
									</td>
									<td><?php echo $emp_name;?></td>
									<td><?php echo $emp_eid;?></td>
									<td><?php echo $Dept_name;?></td>
									<td><?php echo $emp_designation;?></td>
									<td><?php echo $emp_type_name;?></td>
								</tr>
								<?php
								}
								?>
							</tbody>
						</table>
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
	<script src="vendors/scripts/datatable-setting.js"></script></body>
	<!-- Sweetalert 2 -->
<script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>
<script>
	$(function(){
			
			<?php if ($added==1){?>
				Swal.fire({
					title: 'Submitted Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "manual_attendance.php";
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
