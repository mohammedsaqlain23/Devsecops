<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $get_details_AY=mysqli_query($con,"SELECT * FROM `leave_type_mmp` where lt_id='$id'");
    while($getm=mysqli_fetch_assoc($get_details_AY))
    {
		$lt_name=$getm['lt_name'];
		$lt_code=$getm['lt_code'];
		$lt_desc=$getm['lt_desc'];
		$lt_status=$getm['lt_status'];
	}
?>
	<form method="POST" action="m_leave_type.php">
		<div class="modal-body">
			<div class="form-group">
				<label>Leave Type <span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="leave_type" value="<?php echo "$lt_name";?>" placeholder="Leave Type">
				<input class="form-control" type="hidden" name="update_id" value="<?php echo "$id";?>" placeholder="">
			</div>
			<div class="form-group">
				<label>Leave Code<span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="lt_code" value="<?php echo "$lt_code";?>" placeholder="CL/EL/PL">
			</div>
			<div class="form-group">
				<label>Leave Description<span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="lt_desc" value="<?php echo "$lt_desc";?>" placeholder="Short Description">
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
