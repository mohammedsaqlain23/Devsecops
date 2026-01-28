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
	$j_position=$_POST['j_position'];
	$j_dept=$_POST['j_dept'];
	$j_job_desc=$_POST['j_job_desc'];
	$j_job_require=$_POST['j_job_require'];
	//~ $j_job_type=$_POST['j_job_type'];
	$j_about_company=$_POST['j_about_company'];
	$j_other_info=$_POST['j_other_info'];

	$s=mysqli_query($con,"INSERT INTO `job_mmp`(`j_id`, `j_type`, `j_designation`, `j_department`, `j_about_company`, `j_description`, `j_requirement`, 
	`j_other_info`, `j_status`, `j_created`) VALUES ('0','2','$j_position','$j_dept','$j_about_company','$j_job_desc','$j_job_require','$j_other_info','1',
	'$today')");
	if($s)
	{
		$added=1;
	}
	else
	{
		$added=2;
	}
}


if(isset($_GET['status']) AND isset($_GET['id']))
{
	$status=$_GET['status'];
	$id=$_GET['id'];
	$update_q=mysqli_query($con,"UPDATE `applicants_mmp` SET `a_status`='$status' WHERE `a_id`='$id'");
	if($update_q)
	{
		$update_ay=2;
	}
	else
	{
		$update_ay=3;
	}
}

?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Vacancies - Internship</title>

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
								<h4>Vacancies - Internship</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Internship</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#large-modal">Add New Internship</button>
							<button class="btn btn-info" data-toggle="modal" data-target="#large-view-modal">View Internship</button>
						</div>
					</div>
				</div>
				<!-- Export Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">
						<h4 class="text-blue h4">Applicant's</h4>
					</div>
					<div class="pb-20">
						<table class="data-table table stripe hover nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Full Name</th>
									<th>Mobile No</th>
									<th>Applied for</th>
									<th>Attachment</th>
									<th>Status</th>
									<th>Refer By</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$queries=mysqli_query($con,"select * from applicants_mmp where a_job_or_intern='2' order by a_id desc");
								$i=1;
								while($gojo=mysqli_fetch_assoc($queries))
								{
									$a_id=$gojo['a_id'];
									$a_full_name=$gojo['a_full_name'];
									$a_email=$gojo['a_email'];
									$a_contact=$gojo['a_contact'];
									$a_resume=$gojo['a_resume'];
									$a_cover_letter=$gojo['a_cover_letter'];
									$a_job_or_intern=$gojo['a_job_or_intern'];
									$a_job_intern_ids=$gojo['a_job_intern_ids'];
									$a_desc=$gojo['a_desc'];
									$a_status=$gojo['a_status'];
									$a_refered_by=$gojo['a_refered_by'];
									$a_created=$gojo['a_created'];
									
									$tablename = "job_mmp";$idfieldname = "j_id";$fetchfield = "j_designation";$idfieldvalue = $a_job_intern_ids;
									$dept_name = idtoname($tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);
								?>
								<tr>
									<td class="table-plus"><?php echo $i;?></td>
									<td><?php echo $a_full_name;?></td>
									<td><?php echo $a_contact;?></td>
									<td><?php echo $dept_name;?></td>
									<td>
										<?php 
										if(!empty($a_resume))
										{
											?><a href="resume_cover_attachements/resume/<?php echo $a_resume;?>" target="_blank">Resume</a><?php
										}
										elseif(!empty($a_cover_letter))
										{
											?><a href="resume_cover_attachements/cover_letter/<?php echo $a_cover_letter;?>" target="_blank">Cover Letter</a><?php
										}
										elseif(!empty($a_resume) || !empty($a_cover_letter))
										{
											?><a href="resume_cover_attachements/resume/<?php echo $a_resume;?>" target="_blank">Resume</a>
											<a href="resume_cover_attachements/cover_letter/<?php echo $a_cover_letter;?>" target="_blank">Cover Letter</a><?php
										}
										else
										{
											echo "NA";
										}
										?>
									</td>
									<td><?php
									if($a_status==1)
									{
										?><span class="badge badge-pill badge-warning">Processing</span><?php
									}
									elseif($a_status==2)
									{
										?><span class="badge badge-pill badge-success">Hired</span><?php
									}
									else
									{
										?><span class="badge badge-pill badge-danger">Rejected</span><?php
									}
									?>
									</td>
									<td><?php echo $a_refered_by;?></td>
									<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<a class="dropdown-item" href="job.php?status=2&id=<?php echo $a_id;?>" onclick="return confirm('Are You Sure Want To Approve..!')"><i class="icon-copy dw dw-check"></i> Approve</a>
												<a class="dropdown-item" href="job.php?status=3&id=<?php echo $a_id;?>" onclick="return confirm('Are You Sure Want To Reject..!')"><i class="icon-copy dw dw-delete-2"></i> Reject</a>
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
	<div class="modal fade" id="large-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Vacancy</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<form method="POST" action="" enctype="multipart/form-data">
					<div class="modal-body">
						<div class="row"> 
							<div class="col-md-6">
								<div class="form-group">
									<label>Position/Designation<span class="text-danger">*</span></label> 
									<input class="form-control" type="text" name="j_position" placeholder="Enter Position/Designation Name" required>
								</div>
								<div class="form-group">
									<label>Job Description<span class="text-danger">*</span></label>
									<textarea class="form-control" name="j_job_desc" placeholder="Enter text ..." required></textarea>
								</div>
								<div class="form-group">
									<label>Job Requirement<span class="text-danger">*</span></label>
									<textarea class="form-control" name="j_job_require" placeholder="Enter text ..." required></textarea>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Department<span class="text-danger">*</span></label>
									<select class="form-control select2" name="j_dept" required>
										<option selected>Select department</option>
										<?php
										$income_q=mysqli_query($con,"select * from department_type_mmp where dept_status='1' order by dept_name asc");
										while($pooo=mysqli_fetch_assoc($income_q))
										{
											$ih_id=$pooo['dept_id'];
											$ih_name=$pooo['dept_name'];
											?>
											<option value="<?php echo $ih_id;?>"><?php echo $ih_name;?></option>
											<?php
										}
										?>
									</select>
								</div>
								<div class="form-group">
									<label>About Company<span class="text-danger">*</span></label>
									<textarea class="form-control" name="j_about_company" placeholder="Enter text ..." required></textarea>
								</div>
								<div class="form-group">
									<label>Other Information</label>
									<textarea class="form-control" name="j_other_info" placeholder="Enter text ..."></textarea>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" name="submit" class="btn btn-primary">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- VIEW MODAL-->
	<div class="modal fade" id="large-view-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Available Vacancies</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
					<div class="modal-body">
						<div class="pb-20">
						<table class="data-table table stripe hover nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Position</th>
									<th>Dept</th>
									<th>Type</th>
									<th>Status</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$queries=mysqli_query($con,"select * from job_mmp where j_status!='3' and j_type='2' order by j_id desc");
								$i=1;
								while($gojo=mysqli_fetch_assoc($queries))
								{
									$j_id=$gojo['j_id'];
									$j_type=$gojo['j_type'];
									$j_designation=$gojo['j_designation'];
									$j_department=$gojo['j_department'];
									$j_about_company=$gojo['j_about_company'];
									$j_description=$gojo['j_description'];
									$j_requirement=$gojo['j_requirement'];
									$j_other_info=$gojo['j_other_info'];
									$j_status=$gojo['j_status'];
									$j_created=$gojo['j_created'];
									
									$tablename = "department_type_mmp";$idfieldname = "dept_id";$fetchfield = "dept_name";$idfieldvalue = $j_department;
									$Dept_name = idtoname($tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);
								?>
								<tr>
									<td class="table-plus"><?php echo $i;?></td>
									<td><?php echo $j_designation;?></td>
									<td><?php echo $Dept_name;?></td>
									<td><?php if($j_type==1){echo "Job";}else{ echo "Internship";}?></td>
									<td><?php
									if($j_status==1)
									{
										?><span class="badge badge-pill badge-success">Active</span><?php
									}
									else
									{
										?><span class="badge badge-pill badge-danger">In-Active</span><?php
									}
									?>
									</td>
									<td>
										<div class="dropdown">
											<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
												<i class="dw dw-more"></i>
											</a>
											<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
												<!--<a class="dropdown-item" href="javascript:(0)" data-id="<?php echo $j_id; ?>" onclick='<?php echo "hodi(\"$j_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-edit2" aria-hidden="true"></i> Edit</a>-->
												<?php
												if($j_status==1)
												{
													?><a class="dropdown-item" href="job.php?status=2&id=<?php echo $j_id;?>" onclick="return confirm('Are You Sure Want To In-Active..!')"><i class="dw dw-cancel"></i> In-Active</a><?php
												}
												else
												{
													?><a class="dropdown-item" href="job.php?status=1&id=<?php echo $j_id;?>" onclick="return confirm('Are You Sure Want To Active..!')"><i class="dw dw-check"></i> Active</a><?php
												}
												?>
												<a class="dropdown-item" href="job.php?delete=<?php echo $j_id;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="dw dw-delete-3"></i> Delete</a>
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
					window.location = "job.php";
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
					window.location = "job.php";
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
					window.location = "job.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "job.php";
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
