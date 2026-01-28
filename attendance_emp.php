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

$get_date="";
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
	<title>HRMS | Attendace</title>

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
								<h4>Attendace</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Attendance</li>
								</ol>
							</nav>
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
										<input type="month" id="select_date" name="month" class="form-control" value="<?php echo "$get_date"; ?>" required/>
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
									  $query1 = "select *,emp_name from employees_mmp where emp_status='1' AND emp_id='$cid' ORDER by emp_id ASC";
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
