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
    $get_leave_info=mysqli_query($con,"select * from new_leave_assign_mmp where l_assign_e_id='$id'");
    while($oops=mysqli_fetch_assoc($get_leave_info))
    {
		$l_assign_id=$oops['l_assign_id'];
		$l_assign_yearid=$oops['l_assign_yearid'];
		$l_assign_e_id=$oops['l_assign_e_id'];
		$l_assign_type_id=$oops['l_assign_type_id'];
		$l_assign_count=$oops['l_assign_count'];
		
		$year_info=mysqli_query($con,"select * from new_leave_year where l_year_id='$l_assign_yearid'");
		if(mysqli_num_rows($year_info)>0)
		{
			while($llo=mysqli_fetch_assoc($year_info))
			{
				$l_year_name=$llo['l_year_name'];
				$l_start_date=$llo['l_start_date'];
				$l_end_date=$llo['l_end_date'];
			}
		}
	}

?>
	<form method="POST" action="leaves.php">
		<div class="modal-body">
			<div class="row" style="justify-content: center;">
				<div class="col">
					<div class="form-group">
						<label>Year <span class="text-danger">*</span></label>
						<input name="year" class="form-control" type="text" value="<?php echo $l_year_name;?>" placeholder="2024">
					</div>
				</div>
				<div class="col">
					<div class="form-group">
						<label>From Date <span class="text-danger">*</span></label>
						<input name="from_date" class="form-control" type="date" value="<?php echo $l_start_date;?>">
					</div>
				</div>
				<div class="col">
					<div class="form-group">
						<label>To Date <span class="text-danger">*</span></label>
						<input name="to_date" class="form-control" type="date" value="<?php echo $l_end_date;?>">
					</div>
				</div>
			</div>
			<table class="data-table table stripe hover nowrap">
				<thead>
					<tr>
						<th>Sl.No</th>
						<th>Leave Code</th>
						<th>Leave Name</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
					<?php
						$select_qu=mysqli_query($con,"select * from new_leave_assign_mmp where l_assign_e_id='$id' order by l_assign_id ASC");
						$i=1;
						if(mysqli_num_rows($select_qu)>0)
						{
							while($pol=mysqli_fetch_assoc($select_qu))
							{
								$l_assign_e_id=$pol['l_assign_e_id'];
								$l_assign_yearid=$pol['l_assign_yearid'];
								$l_assign_e_id=$pol['l_assign_e_id'];
								$l_assign_type_id=$pol['l_assign_type_id'];
								$l_assign_count=$pol['l_assign_count'];
								
								$queries=mysqli_query($con,"select * from leave_type_mmp where lt_id='$l_assign_type_id' order by lt_id ASC");
								if(mysqli_num_rows($queries)>0)
								{
									while($gojo=mysqli_fetch_assoc($queries))
									{
										$lt_id=$gojo['lt_id'];
										$lt_name=$gojo['lt_name'];
										$lt_code=$gojo['lt_code'];
										$lt_desc=$gojo['lt_desc'];
									}
									?>
									<tr>
										<td class="table-plus"><?php echo $i;?></td>
										<td><?php echo $lt_code;?></td>
										<td><?php echo $lt_name;?></td>
										<td><input type="number" class="form-control" name="leave_value[]" value="<?php echo "$l_assign_count";?>">
											<input type="hidden" value="<?php echo $id;?>" name="emp_id">
											<input type="hidden" value="<?php echo $lt_id;?>" name="lt_id[]">
										</td>
									</tr>
									<?php
								}
							$i++;
							}
						}
						else
						{
							$queries=mysqli_query($con,"select * from leave_type_mmp where lt_status='1' order by lt_id ASC");
							while($gojo=mysqli_fetch_assoc($queries))
							{
								$lt_id=$gojo['lt_id'];
								$lt_name=$gojo['lt_name'];
								$lt_code=$gojo['lt_code'];
								$lt_desc=$gojo['lt_desc'];
							
							?>
							<tr>
								<td class="table-plus"><?php echo $i;?></td>
								<td><?php echo $lt_code;?></td>
								<td><?php echo $lt_name;?></td>
								<td><input type="number" class="form-control" name="leave_value[]" value="0">
									<input type="hidden" value="<?php echo $id;?>" name="emp_id">
									<input type="hidden" value="<?php echo $lt_id;?>" name="lt_id[]">
								</td>
							</tr>
							<?php
							$i++;
							}
						}
					?>
				</tbody>
			</table>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
