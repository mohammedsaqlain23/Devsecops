<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $queries=mysqli_query($con,"select * from income_head_mmp where ih_id='$id' ");
	$i=1;
	while($gojo=mysqli_fetch_assoc($queries))
	{
		$ih_id=$gojo['ih_id'];
		$ih_name=$gojo['ih_name'];
		$ih_status=$gojo['ih_status'];
		$ih_createdat=$gojo['ih_createdat'];
	}
?>
	<form method="POST" action="m_income_c.php">
		<div class="modal-body">
			<div class="form-group">
				<label>Category Name<span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="update_ih_name" value="<?php echo $ih_name;?>" placeholder="Enter Category Name">
				<input class="form-control" type="hidden" name="update_ih_id" value="<?php echo $ih_id;?>">
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
