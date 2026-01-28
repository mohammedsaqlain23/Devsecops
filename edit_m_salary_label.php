<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $get_details_AY=mysqli_query($con,"SELECT * FROM `salary_master_mmp` where sm_id='$id'");
    while($getm=mysqli_fetch_assoc($get_details_AY))
    {
		$sm_name=$getm['sm_name'];
		$sm_status=$getm['sm_status'];
	}
?>
	<form method="POST" action="m_salary_label.php">
		<div class="modal-body">
			<div class="form-group">
				<label>Salary Title <span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="salary_title" value="<?php echo "$sm_name";?>" placeholder="Update Title" required>
				<input class="form-control" type="hidden" name="update_id" value="<?php echo "$id";?>" placeholder="Male/Female/Others">
			</div>
			<div class="form-group">
				<label>Salary Type <span class="text-danger">*</span></label>
				<select class="form-control select2" name="salary_type" required>
					<option selected>Select Type</option>
					<?php
					if($sm_status==1)
					{
						?><option value="1" selected>Earning</option>
						<option value="2">Deduction</option><?php
					}
					else
					{
						?><option value="1">Earning</option>
						<option value="2" selected>Deduction</option><?php
					}
					?>
				</select>
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
