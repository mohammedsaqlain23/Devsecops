<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $get_details_AY=mysqli_query($con,"SELECT * FROM `department_type_mmp` where dept_id='$id'");
    while($getm=mysqli_fetch_assoc($get_details_AY))
    {
		$dept_name=$getm['dept_name'];
		$dept_status=$getm['dept_status'];
	}
?>
	<form method="POST" action="m_department.php">
		<div class="modal-body">
			<div class="form-group">
				<label>Gender <span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="dept_name" value="<?php echo "$dept_name";?>" placeholder="Male/Female/Others">
				<input class="form-control" type="hidden" name="update_id" value="<?php echo "$id";?>" placeholder="Male/Female/Others">
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update_gender" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
