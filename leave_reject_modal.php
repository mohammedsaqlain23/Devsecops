<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];

$l_year_name="";
$l_start_date="";
$l_end_date="";
if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];

?>
	<form method="POST" action="leaves_details.php">
		<div class="modal-body">
			<div class="row" style="justify-content: center;">
				<div class="col">
					<div class="form-group">
						<label>Reason <span class="text-danger">*</span></label>
						<input name="reject_reason" class="form-control" type="text" placeholder="Reason to Reject">
						<input name="reject_id" class="form-control" type="hidden" value="<?php echo $id;?>">
					</div>
				</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update_reject" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
