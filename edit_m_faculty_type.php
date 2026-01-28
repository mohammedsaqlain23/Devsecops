<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $get_details_AY=mysqli_query($con,"SELECT * FROM `employee_type_mmp` where et_id='$id'");
    while($getm=mysqli_fetch_assoc($get_details_AY))
    {
		$et_name=$getm['et_name'];
		$et_status=$getm['et_status'];
	}
?>
	<form method="POST" action="m_faculty_type.php">
		<div class="modal-body">
			<div class="form-group">
				<label>Employee Type <span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="emp_type" value="<?php echo "$et_name";?>" placeholder="Male/Female/Others">
				<input class="form-control" type="hidden" name="update_id" value="<?php echo "$id";?>" placeholder="Male/Female/Others">
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
