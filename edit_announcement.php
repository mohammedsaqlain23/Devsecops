<?php 
include('config.php');
include('a_authenticate.php');
//~ include('idtoname.php');

$cid = $_SESSION['SESS_MEMBER_ID'];


if(isset($_POST['edit_id'])) 
{
    $id = $_POST['edit_id'];
    $query_announce=mysqli_query($con,"select * from announcement_mmp where id='$id'");
	$i=1;
	while($kio=mysqli_fetch_assoc($query_announce))
	{
		$ann_id=$kio['id'];
		$ann_date=$kio['date'];
		$ann_title=$kio['title'];
		$ann_newsfeed=$kio['newsfeed'];
		$ann_description=$kio['description'];
		$ann_added_id=$kio['added_id'];
		$ann_added_by=$kio['added_by'];
		$ann_created_at=$kio['created_at'];
	}
?>
	<form method="POST" action="" enctype="multipart/form-data">
		<div class="modal-body">
			<div class="row"> 
				<div class="col-md-6">
					<div class="form-group">
						<label>Enter the Date<span class="text-danger">*</span></label> 
						<input class="form-control" name="update_id" type="hidden" value="<?php echo $ann_id;?>" required>
						<input class="form-control" name="date" type="date" value="<?php echo $ann_date;?>" required>
					</div>
					<div class="form-group">
						<label>Enter the Title<span class="text-danger">*</span></label>
						<input class="form-control" name="title" type="text" value="<?php echo $ann_title;?>" placeholder="Enter the Title" maxlength="50" required>
					</div>
					
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<label>Upload File</label>
						<input class="form-control" type="file" name="file_data" accept="" id="attachment" multiple />
					</div>
					<div class="form-group">
						<label>Select Announcement Feed<i class="text-danger">*</i></label>
						<select class="form-control select2" name="Newsfeeds" required="required">
							<option value=''>Please select</option>
							
							<?php
							if($ann_newsfeed=="all")
							{
								?><option value="all" selected>Common to All</option><?php
							}
							$dept_q=mysqli_query($con,"select * from department_type_mmp where dept_status='1'");
							while($lil=mysqli_fetch_assoc($dept_q))
							{
								
								if($ann_newsfeed==$lil['dept_name'])
								{
									?><option value="<?php echo $lil['dept_name'];?>" selected><?php echo $lil['dept_name'];?></option><?php
								}
								?><option value="<?php echo $lil['dept_name'];?>"><?php echo $lil['dept_name'];?></option><?php
							}
							?>
						</select>
					</div>
				</div>
			</div>
			<div class="form-group">
				<label>Description</label>
				<textarea class="form-control" name="description"><?php echo $ann_description;?></textarea>
			</div>
		</div>
		<div class="modal-footer">
			<button type="submit" name="update" class="btn btn-primary">Update</button>
		</div>
	</form>
<?php
}
?>
