<?php
include('config.php');
date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");

$added=0;
$deleted=0;
$update_ay=0;

$file_resume="";
$file_cover="";
if(isset($_POST['registration']))
{
	$name=$_POST['name'];
	$email=$_POST['email'];
	//~ $file_resume=$_POST['file_resume'];
	//~ $file_cover=$_POST['file_cover'];
	$contact=$_POST['contact'];
	$job_id=$_POST['job_id'];
	$message=$_POST['message'];
	$refer=$_POST['refer'];
	$j_type=$_POST['j_type'];

	$select_q=mysqli_query($con,"select * from applicants_mmp where a_email='$email' OR a_contact='$contact'");
	if(mysqli_num_rows($select_q)>0)
	{
		$added=3;
	}
	else
	{
		if($j_type==1)
		{
			if(!empty($_FILES['file_resume']['name']) || !empty($_FILES['file_cover']['name'])) 
			{
				// THIS IS FOR THE RESUME
				$file_size_resume = $_FILES['file_resume']['size'];
				$file_tmp_resume = $_FILES['file_resume']['tmp_name'];
				$file_type_resume = $_FILES['file_resume']['type'];
				$filename_resume = $_FILES["file_resume"]["name"];
				$ext_resume = pathinfo($filename_resume, PATHINFO_EXTENSION);
				$resume=time().".".$ext_resume;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				
				// THIS IS FOR THE COVER LETTER
				$file_size_cover = $_FILES['file_cover']['size'];
				$file_tmp_cover = $_FILES['file_cover']['tmp_name'];
				$file_type_cover = $_FILES['file_cover']['type'];
				$filename_cover = $_FILES["file_cover"]["name"];
				$ext_cover = pathinfo($filename_cover, PATHINFO_EXTENSION);
				$cover=time().".".$ext_cover;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				
				if(move_uploaded_file($file_tmp_resume, "resume_cover_attachements/resume/".$resume)!="") 
				{
					//~ echo "INSERT INTO `applicants_mmp`(`a_id`, `a_full_name`, `a_email`, `a_contact`, `a_resume`, `a_cover_letter`, `a_job_or_intern`, `a_job_intern_ids`, 
					//~ `a_desc`, `a_status`, `a_refered_by`, `a_created`) VALUES ('0','$name','$email','$contact','$resume','','1','$job_id',
					//~ '$message','1','$refer','$today')";
					//~ exit();
					$s=mysqli_query($con,"INSERT INTO `applicants_mmp`(`a_id`, `a_full_name`, `a_email`, `a_contact`, `a_resume`, `a_cover_letter`, `a_job_or_intern`, `a_job_intern_ids`, 
					`a_desc`, `a_status`, `a_refered_by`, `a_created`) VALUES ('0','$name','$email','$contact','$resume','','1','$job_id',
					'$message','1','$refer','$today')");
					if($s)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
				elseif(move_uploaded_file($file_tmp_resume, "resume_cover_attachements/resume/".$resume) and move_uploaded_file($file_tmp_cover, "resume_cover_attachements/cover/".$cover)) 
				{
					$s=mysqli_query($con,"INSERT INTO `applicants_mmp`(`a_id`, `a_full_name`, `a_email`, `a_contact`, `a_resume`, `a_cover_letter`, `a_job_or_intern`, `a_job_intern_ids`, 
					`a_desc`, `a_status`, `a_refered_by`, `a_created`) VALUES ('0','$name','$email','$contact','$resume','$cover','1','$job_id',
					'$message','1','$refer','$today')");
					if($s)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
				else
				{
					$added=2;
				}
			}
		}
		else
		{
			if(!empty($_FILES['file_resume']['name']) || !empty($_FILES['file_cover']['name'])) 
			{
				// THIS IS FOR THE RESUME
				$file_size_resume = $_FILES['file_resume']['size'];
				$file_tmp_resume = $_FILES['file_resume']['tmp_name'];
				$file_type_resume = $_FILES['file_resume']['type'];
				$filename_resume = $_FILES["file_resume"]["name"];
				$ext_resume = pathinfo($filename_resume, PATHINFO_EXTENSION);
				$resume=time().".".$ext_resume;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				
				// THIS IS FOR THE COVER LETTER
				$file_size_cover = $_FILES['file_cover']['size'];
				$file_tmp_cover = $_FILES['file_cover']['tmp_name'];
				$file_type_cover = $_FILES['file_cover']['type'];
				$filename_cover = $_FILES["file_cover"]["name"];
				$ext_cover = pathinfo($filename_cover, PATHINFO_EXTENSION);
				$cover=time().".".$ext_cover;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				
				if(move_uploaded_file($file_tmp_resume, "resume_cover_attachements/resume/".$resume)!="") 
				{
					//~ echo "INSERT INTO `applicants_mmp`(`a_id`, `a_full_name`, `a_email`, `a_contact`, `a_resume`, `a_cover_letter`, `a_job_or_intern`, `a_job_intern_ids`, 
					//~ `a_desc`, `a_status`, `a_refered_by`, `a_created`) VALUES ('0','$name','$email','$contact','$resume','','1','$job_id',
					//~ '$message','1','$refer','$today')";
					//~ exit();
					$s=mysqli_query($con,"INSERT INTO `applicants_mmp`(`a_id`, `a_full_name`, `a_email`, `a_contact`, `a_resume`, `a_cover_letter`, `a_job_or_intern`, `a_job_intern_ids`, 
					`a_desc`, `a_status`, `a_refered_by`, `a_created`) VALUES ('0','$name','$email','$contact','$resume','','2','$job_id',
					'$message','1','$refer','$today')");
					if($s)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
				elseif(move_uploaded_file($file_tmp_resume, "resume_cover_attachements/resume/".$resume) and move_uploaded_file($file_tmp_cover, "resume_cover_attachements/cover/".$cover)) 
				{
					$s=mysqli_query($con,"INSERT INTO `applicants_mmp`(`a_id`, `a_full_name`, `a_email`, `a_contact`, `a_resume`, `a_cover_letter`, `a_job_or_intern`, `a_job_intern_ids`, 
					`a_desc`, `a_status`, `a_refered_by`, `a_created`) VALUES ('0','$name','$email','$contact','$resume','$cover','2','$job_id',
					'$message','1','$refer','$today')");
					if($s)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
				else
				{
					$added=2;
				}
			}
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>Company Name | Vacancies</title>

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
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

</head>
<body>
	<div class="login-header box-shadow">
		<div class="container-fluid d-flex justify-content-between align-items-center">
			<div class="brand-logo">
				<a href="index.php">
					<img src="vendors/images/hrms-high-resolution-logo-transparent.png" alt="">
				</a>
			</div>
		</div>
	</div>
	<div class="error-page d-flex align-items-center flex-wrap justify-content-center pd-20">
		<div class="col-md-12">
			<div class="pd-20 card-box mb-30">
				<?php
				$query=mysqli_query($con,"select * from job_mmp where j_Status='1' order by j_id desc");
				while($joop=mysqli_fetch_assoc($query))
				{
					$j_id=$joop['j_id'];
					$j_type=$joop['j_type'];
					$j_designation=$joop['j_designation'];
					$j_department=$joop['j_department'];
					$j_about_company=$joop['j_about_company'];
					$j_description=$joop['j_description'];
					$j_requirement=$joop['j_requirement'];
					$j_other_info=$joop['j_other_info'];
					$j_status=$joop['j_status'];
					$j_created=$joop['j_created'];
				
					?>
					
					<div>
						<h4><?php echo $j_designation;?></h4><br>
						<p>Job Description</p>
						<p><?php echo $j_requirement;?></p>
						<a class="btn btn-primary" href="javascript:(0)" data-id="<?php echo $j_id; ?>" onclick='<?php echo "hodi(\"$j_id\")"; ?>' data-toggle="modal" data-target="#small-modal"> Apply</a>
					</div>
					<hr>
					<?php
				}
				?>
			</div>
		</div>
	</div>

	<div class="modal fade" id="small-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Application Form</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div id="modal-body"></div>
			</div>
		</div>
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<!-- Sweetalert 2 -->
	<script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
	<script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>

	<script>
		$(function(){
				
				<?php if ($added==1){?>
					Swal.fire({
						title: 'Application Submitted Successfully...Our Talent Acquition Team will Get in Touch Soon....!',
						//~ text: 'Expenses add successfully!',
						icon: 'success'
					}).then(function() {
						window.location = "vacancies.php";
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
				 }else if($added==3){ ?>
					
					Swal.fire({
						title: 'You Have Already Submitted the Application. Thank You.....!',
						//~ text: 'Data Not Entered successfully!',
						icon: 'info'
					}).then(function() {
						window.location = "vacancies.php";
					});
					<?php
				 }
				 $added=0;
				 ?>
			 });
	</script>
	<script>
	function hodi(id)
	{
		//	alert(id);
			$.ajax({
				type : 'post',
				url : 'job_application.php', //Here you will fetch records 
				data :  'edit_id='+ id, //Pass $id
				success : function(data){
				$('#modal-body').html(data);//Show fetched data from database
				}
			});
	}
	</script>
</body>
</html>
