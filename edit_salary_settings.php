<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $quer=mysqli_query($con,"select * from salary_setting_mmp where ss_eid='$id' order by ss_sm_id asc");
    if(mysqli_num_rows($quer)>0)
    {
		
		?>
		<form method="POST" action="salary.php">
			<div class="modal-body">
				<div class="table-responsive">
					<table class="table table-striped">
						<thead>
							<th scope="col">Use "Others" to add (e.g.Fringe Benifits)or deduct (e.g.Loan EMI) in the salary component.</th>
							<th>Amount</th>
							<th>Earning/Deduction</th>
						</thead>
						<tbody>
							<?php
							$ss_q=mysqli_query($con,"select * from salary_setting_mmp where ss_eid='$id'");
							while($lop=mysqli_fetch_assoc($quer))
							{
								$ss_id=$lop['ss_id'];
								$ss_eid=$lop['ss_eid'];
								$ss_sm_id=$lop['ss_sm_id'];
								$ss_amount=$lop['ss_amount'];

								$get_q=mysqli_query($con,"select * from salary_master_mmp where sm_id='$ss_sm_id'");
								while($shikamaru=mysqli_fetch_assoc($get_q))
								{
									$sm_id=$shikamaru['sm_id'];
									$sm_name=$shikamaru['sm_name'];
									$sm_status=$shikamaru['sm_status'];
								}
								?>
								<tr>
									<td scope="row"><?php echo $sm_name;?></td>
									<td><input type="hidden" name="arr_id[]" value="<?php echo $sm_id;?>">
									<input type="number" name="amount[]" class="form-control" value="<?php echo $ss_amount;?>"></td>
									<input type="hidden" name="ss_id" class="form-control" value="<?php echo $ss_id;?>"></td>
									<input type="hidden" name="emp_id" class="form-control" value="<?php echo $ss_eid;?>"></td>
									<td><?php if($sm_status==1){ echo "Earning"; } else { echo "Deduction";}?></td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" name="submit" class="btn btn-primary">Update</button>
			</div>
		</form>
	<?php
	}
	else
	{
		?>
		<form method="POST" action="salary.php">
			<div class="modal-body">
				<div class="table-responsive">
					<table class="table table-striped">
						<thead>
							<th scope="col">Use "Others" to add (e.g.Fringe Benifits)or deduct (e.g.Loan EMI) in the salary component.</th>
							<th>Amount</th>
							<th>Earning/Deduction</th>
						</thead>
						<tbody>
							<?php
							$get_q=mysqli_query($con,"select * from salary_master_mmp order by sm_status ASC");
							while($shikamaru=mysqli_fetch_assoc($get_q))
							{
								$sm_id=$shikamaru['sm_id'];
								$sm_name=$shikamaru['sm_name'];
								$sm_status=$shikamaru['sm_status'];
								?>
								<tr>
									<td scope="row"><?php echo $sm_name;?></td>
									<td><input type="hidden" name="arr_id[]" value="<?php echo $sm_id;?>">
										<input type="number" name="amount[]" class="form-control" value="0">
										<input type="hidden" name="emp_id" class="form-control" value="<?php echo $id;?>">
									</td>
									<td><?php if($sm_status==1){ echo "Earning"; } else { echo "Deduction";}?></td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="submit" name="submit" class="btn btn-primary">Submit</button>
			</div>
		</form>
		<?php
	}
}
?>
