<?php 
include('config.php');
//~ include('a_authenticate.php');
//~ include('idtoname.php');

//~ $cid = $_SESSION['SESS_MEMBER_ID'];
if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $query=mysqli_query($con,"select * from job_mmp where j_id='$id'");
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
	}
?>
	<form method="POST" action="vacancies.php" enctype="multipart/form-data">
		<div class="modal-body">
			<div class="row"> 
				<div class="col-md-6">
					<div class="form-group">
						<label style="font-weight:bold;">Name<i class="text-danger">*</i></label>
						<input type="text" class="form-control" name="name" placeholder="Enter Full Name" required>
					</div>
					<div class="form-group">
						<label style="font-weight:bold;">Email<i class="text-danger">*</i></label>
						<input type="email" class="form-control" name="email" placeholder="Enter the Email" required>
					</div>
					<div class="form-group">
						<label style="font-weight:bold;">Upload Cover Letter</label>
						<input type="file" class="form-control" name="file_cover">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label style="font-weight:bold;">Contact Number<i class="text-danger">*</i></label>
						<input type="text" class="form-control" name="contact" placeholder="+91 1234567890" required>
					</div>
					<div class="form-group">
						<label style="font-weight:bold;">Upload Resume<i class="text-danger">*</i></label>
						<input type="file" class="form-control" name="file_resume" required>
						<input type="hidden" class="form-control" name="job_id" value="<?php echo $id;?>" required>
					</div>
					<div class="form-group">
						<label style="font-weight:bold;">Refered By</label>
						<input type="text" class="form-control" name="refer" placeholder="Employee ID">
					</div>
				</div>
				<div class="col-md-12">
					<textarea class="form-control" name="message" placeholder="Type your message...."></textarea>
				</div>
				<div class="modal-footer">
					<input type="" name="j_type" value="<?php echo $j_type;?>">
					<button class="btn btn-primary" type="submit" name="registration">Submit</button>
				</div>
			</div>
		</div>
	</form>
<?php
}
?>
