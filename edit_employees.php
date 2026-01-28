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

$random=$_GET['random'];
$id=$_GET['id'];
if(isset($_POST['update_settings']))
{
	$emp_id=$_POST['emp_id'];
	$emp_email=$_POST['emp_email'];
	$emp_password=$_POST['emp_password'];
	//~ echo "update employees_mmp set emp_email='$emp_email',emp_password='$emp_password' where emp_id='$emp_id'";
	//~ exit();
	if(empty($emp_email))
	{
		$update_settings_q=mysqli_query($con,"update employees_mmp set emp_password='$emp_password' where emp_id='$emp_id'");
	}
	elseif(empty($emp_password))
	{
		$update_settings_q=mysqli_query($con,"update employees_mmp set emp_email='$emp_email' where emp_id='$emp_id'");
	}
	else
	{
		$update_settings_q=mysqli_query($con,"update employees_mmp set emp_email='$emp_email',emp_password='$emp_password' where emp_id='$emp_id'");
	}
	if($update_settings_q)
	{
		echo "<script>alert('Updated Successfully');window.location.href='edit_employees.php?random=$random&id=$id';</script>";
	}
	else
	{
		$update_ay=3;
	}
}

if(isset($_POST['update_others']))
{
	$emp_id=$_POST['emp_id'];
	$emp_pan=$_POST['emp_pan'];
	$emp_pf=$_POST['emp_pf'];
	$emp_aadhaar=$_POST['emp_aadhaar'];
	$emp_esic_no=$_POST['emp_esic_no'];
	$emp_emergency_no=$_POST['emp_emergency_no'];
	$update_others_q=mysqli_query($con,"update employees_mmp SET emp_pan='$emp_pan',emp_pf='$emp_pf',emp_aadhaar='$emp_aadhaar',emp_esic_no='$emp_esic_no',emp_emergency_no='$emp_emergency_no' where emp_id='$id'");
	if($update_others_q)
	{
		echo "<script>alert('Updated Successfully');window.location.href='edit_employees.php?random=$random&id=$id';</script>";
	}
	else
	{
		$update_ay=3;
	}
}

if(isset($_POST['update_bank']))
{
	$emp_id=$_POST['emp_id'];
	$emp_bank_name=$_POST['emp_bank_name'];
	$emp_bank_acc_no=$_POST['emp_bank_acc_no'];
	$emp_bank_branch=$_POST['emp_bank_branch'];
	$emp_bank_ifsc_code=$_POST['emp_bank_ifsc_code'];
	$update_others_q=mysqli_query($con,"update employees_mmp SET emp_bank_name='$emp_bank_name',emp_bank_acc_no='$emp_bank_acc_no',emp_bank_branch='$emp_bank_branch',emp_bank_ifsc_code='$emp_bank_ifsc_code' where emp_id='$emp_id'");
	if($update_others_q)
	{
		echo "<script>alert('Updated Successfully');window.location.href='edit_employees.php?random=$random&id=$id';</script>";
	}
	else
	{
		$update_ay=3;
	}
}


if(isset($_POST['update_profile']))
{
	$emp_id=$_POST['emp_id'];
	$emp_fathername=$_POST['emp_fathername'];
	$emp_mothername=$_POST['emp_mothername'];
	$emp_dob=$_POST['emp_dob'];
	$emp_address=$_POST['emp_address'];
	$emp_profile="";
	if($_FILES['emp_profile']['name']!="") 
	{
		$file_size = $_FILES['emp_profile']['size'];
		$file_tmp = $_FILES['emp_profile']['tmp_name'];
		$file_type = $_FILES['emp_profile']['type'];
		$filename = $_FILES["emp_profile"]["name"];
		$ext = pathinfo($filename, PATHINFO_EXTENSION);
		$new_filename=time().".".$ext;
		//  $allowed_extensions = array( "png", "jpg", "jpeg");

		if(move_uploaded_file($file_tmp, "emp_profiles/".$new_filename))
		{
			//~ echo "update employees_mmp SET emp_profile_photo='$new_filename',emp_fathername='$emp_fathername',emp_mothername='$emp_mothername',emp_dob='$emp_dob',emp_address='$emp_address' where emp_id='$emp_id'";
			//~ exit();
			$update_others_q=mysqli_query($con,"update employees_mmp SET emp_profile_photo='$new_filename',emp_fathername='$emp_fathername',emp_mothername='$emp_mothername',emp_dob='$emp_dob',emp_address='$emp_address' where emp_id='$emp_id'");
			if($update_others_q)
			{
				echo "<script>alert('Updated Successfully');window.location.href='edit_employees.php?random=$random&id=$id';</script>";
			}
			else
			{
				$update_ay=3;
			}
		}
	}
	else
	{
		//~ echo "update employees_mmp SET emp_fathername='$emp_fathername',emp_mothername='$emp_mothername',emp_dob='$emp_dob',emp_address='$emp_address' where emp_id='$id'";
		//~ exit();
		$update_others_q=mysqli_query($con,"update employees_mmp SET emp_fathername='$emp_fathername',emp_mothername='$emp_mothername',emp_dob='$emp_dob',emp_address='$emp_address' where emp_id='$id'");
		if($update_others_q)
		{
			echo "<script>alert('Updated Successfully');window.location.href='edit_employees.php?random=$random&id=$id';</script>";
		}
		else
		{
			$update_ay=3;
		}
	}
}


if(isset($_POST['update_home']))
{
	$emp_id=$_POST['emp_id'];
	$emp_name=$_POST['emp_name'];
	$emp_eid=$_POST['emp_eid'];
	$emp_dept_id=$_POST['emp_dept_id'];
	$emp_type_id=$_POST['emp_type_id'];
	$emp_mobile=$_POST['emp_mobile'];
	$emp_doj=$_POST['emp_doj'];
	$emp_designation=$_POST['emp_designation'];
	$emp_gender_id=$_POST['emp_gender_id'];
	$emp_city=$_POST['emp_city'];
	$emp_state=$_POST['emp_state'];
	$emp_country=$_POST['emp_country'];
	$update_others_q=mysqli_query($con,"update employees_mmp SET emp_name='$emp_name',emp_eid='$emp_eid',emp_dept_id='$emp_dept_id',emp_type_id='$emp_type_id',emp_mobile='$emp_mobile',emp_doj='$emp_doj',emp_designation='$emp_designation',emp_gender='$emp_gender_id',emp_city='$emp_city',emp_state='$emp_state',emp_country='$emp_country' where emp_id='$emp_id'");
	if($update_others_q)
	{
		echo "<script>alert('Updated Successfully');window.location.href='edit_employees.php?random=$random&id=$id';</script>";
	}
	else
	{
		$update_ay=3;
	}
}

if(isset($_GET['random']) && isset($_GET['delete_id']))
{
	$random=$_GET['random'];
	$delete_id=$_GET['delete_id'];

	$update_q=mysqli_query($con,"delete from `employees_mmp` WHERE `emp_id`='$delete_id'");
	if($update_q)
	{
		$deleted=1;
	}
	else
	{
		$deleted=2;
	}
}


// INFORMATION DETAILS
if(isset($_GET['random']) && isset($_GET['id']))
{
	$random=$_GET['random'];
	$id=$_GET['id'];
	$get_details=mysqli_query($con,"select * from employees_mmp where emp_id='$id'");
	while($gojo=mysqli_fetch_assoc($get_details))
	{
		$emp_id=$gojo['emp_id'];
		$emp_dept_id=$gojo['emp_dept_id'];
		$emp_type_id=$gojo['emp_type_id'];
		$emp_eid=$gojo['emp_eid'];
		$emp_name=$gojo['emp_name'];
		$emp_gender=$gojo['emp_gender'];
		$emp_email=$gojo['emp_email'];
		$emp_password=$gojo['emp_password'];
		$emp_mobile=$gojo['emp_mobile'];
		$emp_dob=$gojo['emp_dob'];
		$emp_fathername=$gojo['emp_fathername'];
		$emp_mothername=$gojo['emp_mothername'];
		$emp_address=$gojo['emp_address'];
		$emp_city=$gojo['emp_city'];
		$emp_state=$gojo['emp_state'];
		$emp_country=$gojo['emp_country'];
		$emp_designation=$gojo['emp_designation'];
		$emp_pan=$gojo['emp_pan'];
		$emp_pf=$gojo['emp_pf'];
		$emp_doj=$gojo['emp_doj'];
		$emp_aadhaar=$gojo['emp_aadhaar'];
		$emp_esic_no=$gojo['emp_esic_no'];
		$emp_emergency_no=$gojo['emp_emergency_no'];
		$emp_bank_name=$gojo['emp_bank_name'];
		$emp_bank_acc_no=$gojo['emp_bank_acc_no'];
		$emp_bank_branch=$gojo['emp_bank_branch'];
		$emp_bank_ifsc_code=$gojo['emp_bank_ifsc_code'];
		$emp_profile_photo=$gojo['emp_profile_photo'];
		$emp_wrong_pass_count=$gojo['emp_wrong_pass_count'];
		$emp_status=$gojo['emp_status'];
		$emp_profile_photo=$gojo['emp_profile_photo'];
		
		$emp_created_by=$gojo['emp_created_by'];
		
		$dept_tablename = "department_type_mmp";$idfieldname = "dept_id";$fetchfield = "dept_name";$idfieldvalue = $emp_dept_id;
		$Dept_name = idtoname($dept_tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);

		$emp_type_tablename = "department_type_mmp";$idfieldname = "dept_id";$fetchfield = "dept_name";$idfieldvalue = $emp_type_id;
		$emp_type_name = idtoname($emp_type_tablename,$idfieldname,$idfieldvalue,$fetchfield,$con);
	}
}

?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Employees Details</title>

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
								<h4>Employees Details</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item"><a href="employees.php">Employees</a></li>
									<li class="breadcrumb-item active" aria-current="page">Edit Employees Details</li>
								</ol>
							</nav>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xl-4 col-lg-4 col-md-4 col-sm-12 mb-30">
						<div class="pd-20 card-box height-100-p">
							<div class="profile-photo" style="width:40%">
								<?php
								if(empty($emp_profile_photo))
								{
									?><img src="emp_profiles/no_image.jpg" alt="" class="avatar-photo"><?php
								}
								else
								{
									?><img src="emp_profiles/<?php echo $emp_profile_photo;?>" alt="" class="avatar-photo" ><?php
								}
								?>
							</div>
							<?php
							if($emp_status==1)
							{
								?><h5 class="text-center h5 mb-0"><span class="badge badge-pill badge-success" style="text-align:center;">Active</span></h5><?php
							}
							elseif($emp_status==2)
							{
								?><h5 class="text-center h5 mb-0"><span class="badge badge-pill badge-secondary" style="text-align:center;">In-Active</span></h5><?php
							}
							elseif($emp_status==3)
							{
								?><h5 class="text-center h5 mb-0"><span class="badge badge-pill badge-warning" style="text-align:center;">Notice Period</span></h5><?php
							}
							elseif($emp_status==4)
							{
								?><h5 class="text-center h5 mb-0"><span class="badge badge-pill badge-danger" style="text-align:center;">Relieved</span></h5><?php
							}
							else
							{
								?><h5 class="text-center h5 mb-0"><span class="badge badge-pill badge-info" style="text-align:center;">Account Deleted</span></h5><?php
							}
							?>
							<h5 class="text-center h5 mb-0"><?php echo $emp_name;?></h5>
							<p class="text-center text-muted font-14"><?php echo $emp_designation;?></p>
							<div class="profile-info">
								<h5 class="mb-20 h5 text-blue">Contact Information</h5>
								<ul>
									<li>
										<span>Email Address:</span>
										<?php echo $emp_email;?>
									</li>
									<li>
										<span>Phone Number:</span>
										<?php echo $emp_mobile;?>
									</li>
									<li>
										<span>Country:</span>
										<?php echo $emp_country;?>
									</li>
									<li>
										<span>Address:</span>
										<?php echo $emp_address;?>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-lg-8 col-md-12 col-sm-12 mb-30">
						<div class="pd-20 card-box">
							<div class="tab">
								<ul class="nav nav-pills" role="tablist">
									<li class="nav-item">
										<a class="nav-link active text-blue" data-toggle="tab" href="#home" role="tab" aria-selected="true">Home</a>
									</li>
									<li class="nav-item">
										<a class="nav-link text-blue" data-toggle="tab" href="#profile" role="tab" aria-selected="false">Profile</a>
									</li>
									<li class="nav-item">
										<a class="nav-link text-blue" data-toggle="tab" href="#bank" role="tab" aria-selected="false">Bank Details</a>
									</li>
									<li class="nav-item">
										<a class="nav-link text-blue" data-toggle="tab" href="#others" role="tab" aria-selected="false">Other Details</a>
									</li>
									<li class="nav-item">
										<a class="nav-link text-blue" data-toggle="tab" href="#settings" role="tab" aria-selected="false">Settings</a>
									</li>
								</ul>
								<div class="tab-content">
									<div class="tab-pane fade show active" id="home" role="tabpanel">
										<div class="pd-20">
											<form method="POST" action="">
												<div class="row">
													<div class="col-xl-6">
														<div class="form-group">
															<label>Name<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_name" value="<?php echo $emp_name;?>"  required>
														</div>
														<div class="form-group">
															<label>Employee ID<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_eid" value="<?php echo $emp_eid;?>" required>
														</div>
														<div class="form-group">
															<label>Department<span class="text-danger">*</span></label>
															<select class="custom-select2 form-control" name="emp_dept_id" required>
																<option value="" selected>Select Department</option>
																<?php
																$get_dept_info=mysqli_query($con,"select * from department_type_mmp");
																while($geto=mysqli_fetch_assoc($get_dept_info))
																{
																	$dept_id=$geto['dept_id'];
																	$dept_name=$geto['dept_name'];
																	if($dept_id==$emp_dept_id)
																	{
																		?><option value="<?php echo $dept_id;?>" selected><?php echo $dept_name;?></option><?php
																	}
																	else
																	{
																		?><option value="<?php echo $dept_id;?>"><?php echo $dept_name;?></option><?php
																	}
																}
																?>
															</select>
														</div>
														<div class="form-group">
															<label>Employee Type<span class="text-danger">*</span></label>
															<select class="custom-select2 form-control" name="emp_type_id" required>
																<option value="" selected>Select Employee Type</option>
																<?php
																$get_dept_info=mysqli_query($con,"select * from employee_type_mmp");
																while($geto=mysqli_fetch_assoc($get_dept_info))
																{
																	$et_id=$geto['et_id'];
																	$et_name=$geto['et_name'];
																	if($et_id==$emp_type_id)
																	{
																		?><option value="<?php echo $et_id;?>" selected><?php echo $et_name;?></option><?php
																	}
																	else
																	{
																		?><option value="<?php echo $et_id;?>"><?php echo $et_name;?></option><?php
																	}
																}
																?>
															</select>
														</div>
														<div class="form-group">
															<label>Mobile<span class="text-danger">*</span></label>
															<input type="phonenumber" class="form-control" maxlength="10" name="emp_mobile" value="<?php echo $emp_mobile;?>" required>
														</div>
														<div class="form-group">
															<label>Date of Joining<span class="text-danger">*</span></label>
															<input type="date" class="form-control" name="emp_doj" value="<?php echo $emp_doj;?>" required>
														</div>
													</div>
													<div class="col-xl-6">
														<div class="form-group">
															<label>Designation<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_designation" value="<?php echo $emp_designation;?>" required >
														</div>
														<div class="form-group">
															<label>Gender<span class="text-danger">*</span></label>
															<select class="custom-select2 form-control" name="emp_gender_id" required>
																<option value="" selected>Select Gender</option>
																<?php
																$get_dept_info=mysqli_query($con,"select * from gender_mmp");
																while($geto=mysqli_fetch_assoc($get_dept_info))
																{
																	$g_id=$geto['g_id'];
																	$g_name=$geto['g_name'];
																	if($g_id==$emp_gender)
																	{
																		?><option value="<?php echo $g_id;?>" selected><?php echo $g_name;?></option><?php
																	}
																	else
																	{
																		?><option value="<?php echo $g_id;?>"><?php echo $g_name;?></option><?php
																	}
																}
																?>
															</select>
														</div>
														<div class="form-group">
															<label>City<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_city" value="<?php echo $emp_city;?>" required>
														</div>
														<div class="form-group">
															<label>State<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_state" value="<?php echo $emp_state;?>" required>
														</div>
														<div class="form-group">
															<label>Country<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_country" value="<?php echo $emp_country;?>" required>
															<input type="hidden" class="form-control" name="emp_id" value="<?php echo $emp_id;?>" required>
														</div>
													</div>
												</div><hr>
												<button class="btn btn-primary" name="update_home">Update</button>
											</form>
										</div>
									</div>
									<div class="tab-pane fade" id="profile" role="tabpanel" enctype="multipart/form-data">
										<div class="pd-20">
											<form method="POST" action="" enctype="multipart/form-data">
												<div class="row">
													<div class="col-xl-6">
														<div class="form-group">
															<label>Profile <span class="text-danger">(PNG only)</span></label>
															<input type="file" class="form-control" name="emp_profile" value="<?php echo $emp_profile_photo;?>">
														</div>
														<div class="form-group">
															<label>Date of Birth<span class="text-danger">*</span></label>
															<input type="date" class="form-control" name="emp_dob" value="<?php echo $emp_dob;?>" required>
														</div>
														<div class="form-group">
															<label>Father Name<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_fathername" value="<?php echo $emp_fathername;?>" required>
														</div>
													</div>
													<div class="col-xl-6">
														<div class="form-group">
															<label>Mother Name<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_mothername" value="<?php echo $emp_mothername;?>" required>
															<input type="hidden" class="form-control" name="emp_id" value="<?php echo $emp_id;?>" required>
														</div>
														<div class="form-group">
															<label>Address<span class="text-danger">*</span></label>
															<textarea class="form-control" name="emp_address" required><?php echo $emp_address;?></textarea>
														</div>
													</div>
												</div><hr>
												<button class="btn btn-primary" name="update_profile">Update</button>
											</form>
										</div>
									</div>
									<div class="tab-pane fade" id="bank" role="tabpanel">
										<div class="pd-20">
											<form method="POST" action="">
												<div class="row">
													<div class="col-xl-6">
														<div class="form-group">
															<label>Bank Name<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_bank_name" value="<?php echo $emp_bank_name;?>" required>
														</div>
														<div class="form-group">
															<label>Account No<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_bank_acc_no" value="<?php echo $emp_bank_acc_no;?>" required>
														</div>
													</div>
													<div class="col-xl-6">
														<div class="form-group">
															<label>Branch<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_bank_branch" value="<?php echo $emp_bank_branch;?>" required>
														</div>
														<div class="form-group">
															<label>IFSC Code<span class="text-danger">*</span></label>
															<input type="text" class="form-control" name="emp_bank_ifsc_code" value="<?php echo $emp_bank_ifsc_code;?>" required>
															<input name="emp_id" type="hidden" value="<?php echo $emp_id;?>">
														</div>
													</div>
												</div><hr>
												<button class="btn btn-primary" name="update_bank">Update</button>
											</form>
										</div>
									</div>
									<div class="tab-pane fade" id="others" role="tabpanel">
										<div class="pd-20">
											<form method="POST" action="">
												<div class="row">
													<div class="col-xl-6">
														<div class="form-group">
															<label>Pan No<span class="text-danger">*</span></label>
															<input type="text" class="form-control" maxlength="10" name="emp_pan" value="<?php echo $emp_pan;?>" required>
														</div>
														<div class="form-group">
															<label>Employee PF<span class="text-danger">*</span></label>
															<input type="text" class="form-control" maxlength="22" name="emp_pf" value="<?php echo $emp_pf;?>" required>
														</div>
														<div class="form-group">
															<label>Aadhaar No<span class="text-danger">*</span></label>
															<input type="text" class="form-control" maxlength="12" name="emp_aadhaar" value="<?php echo $emp_aadhaar;?>" required>
														</div>
													</div>
													<div class="col-xl-6">
														<div class="form-group">
															<label>ESIC No<span class="text-danger">*</span></label>
															<input type="text" class="form-control" maxlength="17" name="emp_esic_no" value="<?php echo $emp_esic_no;?>" required>
														</div>
														<div class="form-group">
															<label>Emergency No<span class="text-danger">*</span></label>
															<input type="phonenumber" class="form-control" maxlength="10" name="emp_emergency_no" value="<?php echo $emp_emergency_no;?>" required>
															<input name="emp_id" type="hidden" value="<?php echo $emp_eid;?>">
														</div>
													</div>
												</div><hr>
												<button class="btn btn-primary" name="update_others">Update</button>
											</form>
										</div>
									</div>
									<div class="tab-pane fade" id="settings" role="tabpanel">
										<div class="pd-20">
											<form method="POST" action="">
												<div class="row">
													<div class="col-xl-6">
														<div class="form-group">
															<label>Email</label>
															<input type="text" class="form-control" value="<?php echo $emp_email;?>" readonly>
														</div>
													</div>
													<div class="col-xl-6">
														<div class="form-group">
															<label>Password</label>
															<input type="text" class="form-control" value="<?php echo $emp_password;?>" readonly>
														</div>
													</div>
												</div><hr>
												<div class="row">
													<div class="col-xl-6">
														<div class="form-group">
															<label>Update Email</label>
															<input type="text" class="form-control" name="emp_email">
														</div>
													</div>
													<div class="col-xl-6">
														<div class="form-group">
															<label>Update Password</label>
															<input type="text" class="form-control" name="emp_password">
															<input type="hidden" class="form-control" name="emp_id" value="<?php echo $emp_id;?>">
														</div>
													</div>
												</div>
												<hr>
												<button class="btn btn-primary" name="update_settings">Update</button>
												<a class="btn btn-danger" href="edit_employees.php?random=<?php echo $_GET['random'];?>&delete_id=<?php echo $_GET['id'];?>" onclick="return confirm('Are You Sure Want To Delete Parmanently, It Would Notable Recover....!')"><i class="dw dw-delete-3"> Delete Account</i></a><?php
											
												?>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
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
					window.location = "m_leave_type.php";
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
					window.location = "m_leave_type.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "m_leave_type.php";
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
            url : 'edit_m_leave_type.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}
</script>
</html>
