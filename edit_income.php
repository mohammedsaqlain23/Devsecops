<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $queries=mysqli_query($con,"select * from income_mmp where i_id='$id'");
	$i=1;
	while($gojo=mysqli_fetch_assoc($queries))
	{
		$i_id=$gojo['i_id'];
		$i_ih_id=$gojo['i_ih_id'];
		$i_invoice_number=$gojo['i_invoice_number'];
		$i_amount=$gojo['i_amount'];
		$i_name=$gojo['i_name'];
		$i_payment_mode=$gojo['i_payment_mode'];
		$i_date=$gojo['i_date'];
		$i_payment_status=$gojo['i_payment_status'];
		$i_desc=$gojo['i_desc'];
		$i_attchments=$gojo['i_attchments'];
		$i_year_id=$gojo['i_year_id'];
		$i_created_at=$gojo['i_created_at'];
	}
?>
	<form method="POST" action="income.php" enctype="multipart/form-data">
		<div class="modal-body">
			<div class="row"> 
				<div class="col-md-6">
					<div class="form-group">
						<label>Income Name<span class="text-danger">*</span></label> 
						<input class="form-control" type="text" name="i_name" value="<?php echo $i_name;?>" placeholder="Enter Category Name" required>
					</div>
					<div class="form-group">
						<label>Date<span class="text-danger">*</span></label>
						<input class="form-control" type="date" name="i_date" value="<?php echo $i_date;?>"required>
					</div>
					<div class="form-group">
						<label>Attachment</label>
						<input class="form-control" type="file" name="i_attchments" >
					</div>
					<div class="form-group">
						<label>Year<span class="text-danger">*</span></label>
						<input class="form-control" type="text" name="i_year" value="<?php echo $i_year_id;?>" required placeholder="2025">
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Select Income Type<span class="text-danger">*</span></label>
						<select class="form-control select2" name="i_ih_id" required>
							<option>Select Income Type</option>
							<?php
							$income_q=mysqli_query($con,"select * from income_head_mmp");
							while($pooo=mysqli_fetch_assoc($income_q))
							{
								$ih_id=$pooo['ih_id'];
								$ih_name=$pooo['ih_name'];
								if($i_ih_id==$ih_id)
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
						<input class="form-control" type="number" name="i_amount" value="<?php echo $i_amount;?>" readonly placeholder="Enter Amount">
					</div>
					<div class="form-group">
						<label>Payment Mode<span class="text-danger">*</span></label>
						<select class="form-control select2" name="i_payment_mode" required>
							<option>Select Payment Mode</option>
							<?php
							if($i_payment_mode==1)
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
							elseif($i_payment_mode==2)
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
							elseif($i_payment_mode==3)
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
							elseif($i_payment_mode==4)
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
							elseif($i_payment_mode==5)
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
							elseif($i_payment_mode==6)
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
							if($i_payment_status==1)
							{
								?>
								<option value="1" selected>Paid</option>
								<option value="2">Pending</option>
								<option value="3">Cancelled</option>
								<?php
							}
							elseif($i_payment_status==2)
							{
								?>
								<option value="1">Paid</option>
								<option value="2" selected>Pending</option>
								<option value="3">Cancelled</option>
								<?php
							}
							elseif($i_payment_status==3)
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
				<textarea class="form-control" name="i_desc"value="<?php echo $i_desc;?>"><?php echo $i_desc;?></textarea>
			</div>
		</div>
		<div class="modal-footer">
			<input type="hidden" name="update_id" value="<?php echo $id;?>">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
