<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $queries=mysqli_query($con,"select * from expenses_master_mmp where u_id='$id'");
	$i=1;
	while($gojo=mysqli_fetch_assoc($queries))
	{
		$u_id=$gojo['u_id'];
		$u_name=$gojo['u_name'];
		$status=$gojo['status'];
		$created_at=$gojo['created_at'];
	}
?>
	<form method="POST" action="m_expenses_c.php">
		<div class="modal-body">
			<div class="form-group">
				<label>Category Name<span class="text-danger">*</span></label>
				<input class="form-control" type="text" name="update_ec_name" value="<?php echo $u_name;?>" placeholder="Enter Category Name">
				<input class="form-control" type="hidden" name="update_ec_id" value="<?php echo $u_id;?>">
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
