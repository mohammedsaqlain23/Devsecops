<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $queries=mysqli_query($con,"select * from expenses_mmp where id='$id'");
	$i=1;
	while($gojo=mysqli_fetch_assoc($queries))
	{
		$e_id=$gojo['id'];
		$e_h_id=$gojo['expense_head_id'];
		$e_amount=$gojo['amount'];
		$e_to_whom=$gojo['to_whom'];
		$e_payment_mode=$gojo['payment_mode'];
		$e_date=$gojo['expenses_date'];
		$e_payment_status=$gojo['payment_status'];
		$e_reference=$gojo['reference'];
		$e_paid_by=$gojo['paid_by'];
		$e_notes=$gojo['notes'];
		$e_attchments=$gojo['attchments'];
		$e_year_id=$gojo['year_id'];
		$e_created_at=$gojo['created_at'];
	}
?>
	<form method="POST" action="expenses.php" enctype="multipart/form-data">
		<div class="modal-body">
			<div class="row"> 
				<div class="col-md-6">
					<div class="form-group">
						<label>Purchaser Name<span class="text-danger">*</span></label> 
						<input class="form-control" type="text" name="i_name" value="<?php echo $e_to_whom;?>" placeholder="Enter Category Name" required>
					</div>
					<div class="form-group">
						<label>Date<span class="text-danger">*</span></label>
						<input class="form-control" type="date" name="i_date" value="<?php echo $e_date;?>"required>
					</div>
					<div class="form-group">
						<label>Attachment</label>
						<input class="form-control" type="file" name="i_attchments" >
					</div>
					<div class="form-group">
						<label>Year<span class="text-danger">*</span></label>
						<input class="form-control" type="text" name="i_year" value="<?php echo $e_year_id;?>" required placeholder="2025">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Select Expenses Type<span class="text-danger">*</span></label>
						<select class="form-control select2" name="i_ih_id" required>
							<option>Select Expenses Type</option>
							<?php
							$income_q=mysqli_query($con,"select * from expenses_master_mmp");
							while($pooo=mysqli_fetch_assoc($income_q))
							{
								$ih_id=$pooo['u_id'];
								$ih_name=$pooo['u_name'];
								if($e_h_id==$ih_id)
								{
									?><option value="<?php echo $ih_id;?>" selected><?php echo $ih_name;?></option><?php
								}
								else
								{
									?><option value="<?php echo $ih_id;?>"><?php echo $ih_name;?></option><?php
								}
							}
							?>
						</select>
					</div>
					<div class="form-group">
						<label>Amount</label>
						<input class="form-control" type="number" name="i_amount" value="<?php echo $e_amount;?>" readonly placeholder="Enter Amount">
					</div>
					<div class="form-group">
						<label>Payment Mode<span class="text-danger">*</span></label>
						<select class="form-control select2" name="i_payment_mode" required>
							<option>Select Payment Mode</option>
							<?php
							if($e_payment_mode==1)
							{
								?>
								<option value="1" selected>Cash</option>
								<option value="2">Online</option>
								<option value="3">RTGS</option>
								<option value="4">NEFT</option>
								<option value="5">Cheque</option>
								<option value="6">UPI</option>
								<?php
							}
							elseif($e_payment_mode==2)
							{
								?>
								<option value="1" >Cash</option>
								<option value="2"selected>Online</option>
								<option value="3">RTGS</option>
								<option value="4">NEFT</option>
								<option value="5">Cheque</option>
								<option value="6">UPI</option>
								<?php
							}
							elseif($e_payment_mode==3)
							{
								?>
								<option value="1" >Cash</option>
								<option value="2">Online</option>
								<option value="3"selected>RTGS</option>
								<option value="4">NEFT</option>
								<option value="5">Cheque</option>
								<option value="6">UPI</option>
								<?php
							}
							elseif($e_payment_mode==4)
							{
								?>
								<option value="1" >Cash</option>
								<option value="2">Online</option>
								<option value="3" selected>RTGS</option>
								<option value="4">NEFT</option>
								<option value="5">Cheque</option>
								<option value="6">UPI</option>
								<?php
							}
							elseif($e_payment_mode==5)
							{
								?>
								<option value="1" >Cash</option>
								<option value="2">Online</option>
								<option value="3">RTGS</option>
								<option value="4">NEFT</option>
								<option value="5" selected>Cheque</option>
								<option value="6">UPI</option>
								<?php
							}
							elseif($e_payment_mode==6)
							{
								?>
								<option value="1" >Cash</option>
								<option value="2">Online</option>
								<option value="3">RTGS</option>
								<option value="4">NEFT</option>
								<option value="5">Cheque</option>
								<option value="6" selected>UPI</option>
								<?php
							}
							else
							{
								?>
								<option value="1">Cash</option>
								<option value="2">Online</option>
								<option value="3">RTGS</option>
								<option value="4">NEFT</option>
								<option value="5">Cheque</option>
								<option value="6">UPI</option>
								<?php
							}
							?>
						</select>
					</div>
					<div class="form-group">
						<label>Payment Status<span class="text-danger">*</span></label>
						<select class="form-control select2" name="i_payment_status" required>
							<option>Select Payment Mode</option>
							<?php
							if($e_payment_status==1)
							{
								?>
								<option value="1" selected>Paid</option>
								<option value="2">Pending</option>
								<option value="3">Cancelled</option>
								<?php
							}
							elseif($e_payment_status==2)
							{
								?>
								<option value="1">Paid</option>
								<option value="2" selected>Pending</option>
								<option value="3">Cancelled</option>
								<?php
							}
							elseif($e_payment_status==3)
							{
								?>
								<option value="1">Paid</option>
								<option value="2">Pending</option>
								<option value="3" selected>Cancelled</option>
								<?php
							}
							else
							{
								?>
								<option value="1">Paid</option>
								<option value="2">Pending</option>
								<option value="3">Cancelled</option>
								<option value="4">Delete</option>
								<?php
							}
							?>
						</select>
					</div>
				</div>
			</div>
			<div class="form-group">
				<label>Description</label>
				<textarea class="form-control" name="i_desc"><?php echo $e_notes;?></textarea>
			</div>
		</div>
		<div class="modal-footer">
			<input type="hidden" name="update_id" value="<?php echo $e_id;?>">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
