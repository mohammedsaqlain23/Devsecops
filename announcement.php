<?php
include("config.php");
include("a_authenticate.php");
include("idtoname.php");
$cid = $_SESSION['SESS_MEMBER_ID'];

date_default_timezone_set('Asia/Calcutta');
$today = date("Y-m-d H:i:s");

$added=0;
$deleted=0;
$update_ay=0;

if(isset($_POST['submit'])) 
{
	$date = $_POST['date'];
	$title = $_POST['title'];
	$Newsfeeds = $_POST['Newsfeeds'];
	$description=$_POST['description'];

	$query_desg=mysqli_query($con,"select * from employees_mmp where emp_status='1'");
	if(mysqli_num_rows($query_desg)>0)
	{
		while($lip=mysqli_fetch_assoc($query_desg))
		{
			$desg=$lip['emp_designation'];
		}
	}
	if(($_SESSION['SESS_WHO'])=="SUPER_ADMIN" || ($_SESSION['SESS_WHO'])=="ADMIN")
	{
		if($Newsfeeds=="all")
		{
			
			if($_FILES['file_data']['name']!="") 
			{
				$file_size = $_FILES['file_data']['size'];
				$file_tmp = $_FILES['file_data']['tmp_name'];
				$file_type = $_FILES['file_data']['type'];
				$filename = $_FILES["file_data"]["name"];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);
				$new_filename=time().".".$ext;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				
				if(move_uploaded_file($file_tmp, "announcement/".$new_filename)) 
				{
					$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
					('0','$date','$title','all','$description','0','Admin','$today')");
					$sele_q=mysqli_query($con,"select * from announcement_mmp order by id desc limit 1");
					while($cut=mysqli_fetch_assoc($sele_q))
					{
						$announcement_id=$cut['id'];
					}
					$annou_q=mysqli_query($con,"INSERT INTO `announcement_document_mmp`(`id`, `news_id`, `url`, `filename`, `created_at`) VALUES 
					('0','$announcement_id','','$new_filename','$today')");
					if($annou_q)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
			}
			else
			{
				$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
				('0','$date','$title','all','$description','0','Admin','$today')");
				if($ins_q)
				{
					$added=1;
				}
				else
				{
					$added=2;
				}
			}
		}
		else
		{
			if($_FILES['file_data']['name']!="") 
			{
				$file_size = $_FILES['file_data']['size'];
				$file_tmp = $_FILES['file_data']['tmp_name'];
				$file_type = $_FILES['file_data']['type'];
				$filename = $_FILES["file_data"]["name"];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);
				$new_filename=time().".".$ext;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				
				if(move_uploaded_file($file_tmp, "announcement/".$new_filename)) 
				{
					$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
					('0','$date','$title','$Newsfeeds','$description','0','Admin','$today')");
					$sele_q=mysqli_query($con,"select * from announcement_mmp order by id desc limit 1");
					while($cut=mysqli_fetch_assoc($sele_q))
					{
						$announcement_id=$cut['id'];
					}
					$annou_q=mysqli_query($con,"INSERT INTO `announcement_document_mmp`(`id`, `news_id`, `url`, `filename`, `created_at`) VALUES 
					('0','$announcement_id','','$new_filename','$today')");
					if($annou_q)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
			}
			else
			{
				$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
				('0','$date','$title','$Newsfeeds','$description','0','Admin','$today')");
				if($ins_q)
				{
					$added=1;
				}
				else
				{
					$added=2;
				}
			}
		}
	}
	if(($_SESSION['SESS_WHO'])=="EMP")
	{
		$query_desg=mysqli_query($con,"select * from employees_mmp where emp_id='$cid' and emp_status='1'");
		if(mysqli_num_rows($query_desg)>0)
		{
			while($lip=mysqli_fetch_assoc($query_desg))
			{
				$desg=$lip['emp_designation'];
			}
		}
		if($Newsfeeds=="all")
		{
			
			if($_FILES['file_data']['name']!="") 
			{
				$file_size = $_FILES['file_data']['size'];
				$file_tmp = $_FILES['file_data']['tmp_name'];
				$file_type = $_FILES['file_data']['type'];
				$filename = $_FILES["file_data"]["name"];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);
				$new_filename=time().".".$ext;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				
				if(move_uploaded_file($file_tmp, "announcement/".$new_filename)) 
				{
					$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
					('0','$date','$title','all','$description','0','Admin','$today')");
					$sele_q=mysqli_query($con,"select * from announcement_mmp order by id desc limit 1");
					while($cut=mysqli_fetch_assoc($sele_q))
					{
						$announcement_id=$cut['id'];
					}
					$annou_q=mysqli_query($con,"INSERT INTO `announcement_document_mmp`(`id`, `news_id`, `url`, `filename`, `created_at`) VALUES 
					('0','$announcement_id','','$new_filename','$today')");
					if($annou_q)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
			}
			else
			{
				$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
				('0','$date','$title','all','$description','0','Admin','$today')");
				if($delete_qq)
				{
					$added=1;
				}
				else
				{
					$added=2;
				}
			}
		}
		else
		{
			if($desg=="TL" || $desg=="Team Lead" || $desg=="Manager" || $desg=="TEAM LEAD" || $desg=="MANAGER" || $desg=="HR" || $desg=="Hr")
			{
				if($_FILES['file_data']['name']!="") 
				{
					$file_size = $_FILES['file_data']['size'];
					$file_tmp = $_FILES['file_data']['tmp_name'];
					$file_type = $_FILES['file_data']['type'];
					$filename = $_FILES["file_data"]["name"];
					$ext = pathinfo($filename, PATHINFO_EXTENSION);
					$new_filename=time().".".$ext;
					//  $allowed_extensions = array( "png", "jpg", "jpeg");
					
					if(move_uploaded_file($file_tmp, "announcement/".$new_filename)) 
					{
						$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
						('0','$date','$title','$Newsfeeds','$description','$cid','$desg','$today')");
						$sele_q=mysqli_query($con,"select * from announcement_mmp order by id desc limit 1");
						while($cut=mysqli_fetch_assoc($sele_q))
						{
							$announcement_id=$cut['id'];
						}
						$annou_q=mysqli_query($con,"INSERT INTO `announcement_document_mmp`(`id`, `news_id`, `url`, `filename`, `created_at`) VALUES 
						('0','$announcement_id','','$new_filename','$today')");
						if($annou_q)
						{
							$added=1;
						}
						else
						{
							$added=2;
						}
					}
				}
				else
				{
					$ins_q=mysqli_query($con,"INSERT INTO `announcement_mmp`(`id`, `date`, `title`, `newsfeed`, `description`, `added_id`, `added_by`, `created_at`) VALUES 
					('0','$date','$title','$Newsfeeds','$description','$cid','$desg','$today')");
					if($ins_q)
					{
						$added=1;
					}
					else
					{
						$added=2;
					}
				}
			}
		}
	}
}

if(isset($_POST['update'])) 
{
	$date = $_POST['date'];
	$title = $_POST['title'];
	$Newsfeeds = $_POST['Newsfeeds'];
	$description=$_POST['description'];
	$update_id=$_POST['update_id'];

	$query_desg=mysqli_query($con,"select * from employees_mmp where emp_status='1'");
	if(mysqli_num_rows($query_desg)>0)
	{
		while($lip=mysqli_fetch_assoc($query_desg))
		{
			$desg=$lip['emp_designation'];
		}
	}
	if(($_SESSION['SESS_WHO'])=="SUPER_ADMIN")
	{
		if($Newsfeeds=="all")
		{
			if($_FILES['file_data']['name']!="") 
			{
				$file_size = $_FILES['file_data']['size'];
				$file_tmp = $_FILES['file_data']['tmp_name'];
				$file_type = $_FILES['file_data']['type'];
				$filename = $_FILES["file_data"]["name"];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);
				$new_filename=time().".".$ext;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				if(move_uploaded_file($file_tmp, "announcement/".$new_filename)) 
				{
					$ins_q=mysqli_query($con,"UPDATE `announcement_mmp` SET `date`='$date',`title`='$title',`newsfeed`='All',`description`='$description' WHERE `id`='$update_id'");
					$sele_q=mysqli_query($con,"delete from announcement_document_mmp where news_id='$update_id'");
					$annou_q=mysqli_query($con,"INSERT INTO `announcement_document_mmp`(`id`, `news_id`, `url`, `filename`, `created_at`) VALUES ('0','$update_id','','$new_filename','$today')");
					if($delete_qq)
					{
						$update_ay=1;
					}
					else
					{
						$update_ay=2;
					}
				}
			}
			else
			{
				$ins_q=mysqli_query($con,"UPDATE `announcement_mmp` SET `date`='$date',`title`='$title',`newsfeed`='All',`description`='$description' WHERE `id`='$update_id'");
				if($ins_q)
				{
					$update_ay=1;
				}
				else
				{
					$update_ay=2;
				}
			}
		}
		else
		{
			if($_FILES['file_data']['name']!="") 
			{
				$file_size = $_FILES['file_data']['size'];
				$file_tmp = $_FILES['file_data']['tmp_name'];
				$file_type = $_FILES['file_data']['type'];
				$filename = $_FILES["file_data"]["name"];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);
				$new_filename=time().".".$ext;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				if(move_uploaded_file($file_tmp, "announcement/".$new_filename)) 
				{
					$ins_q=mysqli_query($con,"UPDATE `announcement_mmp` SET `date`='$date',`title`='$title',`newsfeed`='$Newsfeeds',`description`='$description' WHERE `id`='$update_id'");
					$sele_q=mysqli_query($con,"delete from announcement_document_mmp where news_id='$update_id'");
					$annou_q=mysqli_query($con,"INSERT INTO `announcement_document_mmp`(`id`, `news_id`, `url`, `filename`, `created_at`) VALUES ('0','$update_id','','$new_filename','$today')");
					if($delete_qq)
					{
						$update_ay=1;
					}
					else
					{
						$update_ay=2;
					}
				}
			}
			else
			{
				$ins_q=mysqli_query($con,"UPDATE `announcement_mmp` SET `date`='$date',`title`='$title',`newsfeed`='$Newsfeeds',`description`='$description' WHERE `id`='$update_id'");
				if($ins_q)
				{
					$update_ay=1;
				}
				else
				{
					$update_ay=2;
				}
			}
		}
	}
	else
	{
		if($desg=="TL" || $desg=="Team Lead" || $desg=="Manager" || $desg=="TEAM LEAD" || $desg=="MANAGER" || $desg=="HR" || $desg=="Hr")
		{
			if($_FILES['file_data']['name']!="") 
			{
				$file_size = $_FILES['file_data']['size'];
				$file_tmp = $_FILES['file_data']['tmp_name'];
				$file_type = $_FILES['file_data']['type'];
				$filename = $_FILES["file_data"]["name"];
				$ext = pathinfo($filename, PATHINFO_EXTENSION);
				$new_filename=time().".".$ext;
				//  $allowed_extensions = array( "png", "jpg", "jpeg");
				if(move_uploaded_file($file_tmp, "announcement/".$new_filename)) 
				{
					$ins_q=mysqli_query($con,"UPDATE `announcement_mmp` SET `date`='$date',`title`='$title',`newsfeed`='$Newsfeeds',`description`='$description' WHERE `id`='$update_id'");
					$sele_q=mysqli_query($con,"delete from announcement_document_mmp where news_id='$update_id'");
					$annou_q=mysqli_query($con,"INSERT INTO `announcement_document_mmp`(`id`, `news_id`, `url`, `filename`, `created_at`) VALUES ('0','$update_id','','$new_filename','$today')");
					if($delete_qq)
					{
						$update_ay=1;
					}
					else
					{
						$update_ay=2;
					}
				}
			}
			else
			{
				$ins_q=mysqli_query($con,"UPDATE `announcement_mmp` SET `date`='$date',`title`='$title',`newsfeed`='$Newsfeeds',`description`='$description' WHERE `id`='$update_id'");
				if($ins_q)
				{
					$update_ay=1;
				}
				else
				{
					$update_ay=2;
				}
			}
		}
	}
}

if(isset($_GET['delete']))
{
	$delete_id=$_GET['delete'];
	$delete_q=mysqli_query($con,"delete from announcement_mmp where id='$delete_id'");
	$delete_qq=mysqli_query($con,"delete from announcement_document_mmp where news_id='$delete_id'");
	if($delete_qq)
	{
		$deleted=1;
	}
	else
	{
		$deleted=2;
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Announcements</title>

	<!-- Site favicon -->
	<link rel="apple-touch-icon" sizes="180x180" href="vendors/images/HRMS-only-logo-removebg-preview.png">
	<link rel="icon" type="image/png" sizes="32x32" href="vendors/images/HRMS-only-logo-removebg-preview.png">
	<link rel="icon" type="image/png" sizes="16x16" href="vendors/images/HRMS-only-logo-removebg-preview.png">

	<!-- Mobile Specific Metas -->
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

	<!-- Google Font -->
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
	<!-- CSS -->
	<link rel="stylesheet" type="text/css" href="vendors/styles/core.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/icon-font.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="src/plugins/datatables/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">
</head>
<body>
	<?php

	include("includes/header.php");
	include("includes/sidebar.php");?>
	
	<div class="main-container">
		<div class="pd-ltr-20 xs-pd-20-10">
			<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Announcements</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Announcements</li>
								</ol>
							</nav>
						</div>
						<?php
						if($_SESSION['SESS_WHO']=='SUPER_ADMIN' || $_SESSION['SESS_WHO']=='ADMIN')
						{
							?><div class="col-md-6 col-sm-12 text-right">
								<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Announcements</button>
							</div>
						<?php
						}
						else
						{
							$query_desg=mysqli_query($con,"select * from employees_mmp where emp_id='$cid' and emp_status='1'");
							if(mysqli_num_rows($query_desg)>0)
							{
								while($lip=mysqli_fetch_assoc($query_desg))
								{
									$desg=$lip['emp_designation'];
								}
							}
							if($desg=="TL" || $desg=="Team Lead" || $desg=="Manager" || $desg=="TEAM LEAD" || $desg=="MANAGER" || $desg=="HR" || $desg=="Hr")
							{
								?><div class="col-md-6 col-sm-12 text-right">
									<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Announcements</button>
								</div>
							<?php
							}
						}
						?>
					</div>
				</div>
				<!-- Export Datatable start -->
				<div class="card-box mb-30">
					<div class="pd-20">

					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Title</th>
									<th>Date</th>
									<th>News For</th>
									<th>Added By</th>
									<th>Attachment</th>
									<th>Description</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$query_announce=mysqli_query($con,"select * from announcement_mmp order by id Desc");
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
									
									$doc_filename="";
									$select_document_q=mysqli_query($con,"select * from announcement_document_mmp where news_id='$ann_id'");
									if(mysqli_num_rows($select_document_q)>0)
									{
										while($doc=mysqli_fetch_assoc($select_document_q))
										{
											$doc_id=$doc['id'];
											//~ $news_id=$doc['news_id'];
											$doc_filename=$doc['filename'];
											$created_at=$doc['created_at'];
										}
									}
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><?php echo $ann_title;?></td>
										<td><?php echo $ann_date;?></td>
										<td><?php echo $ann_newsfeed;?></td>
										<td><?php echo $ann_added_by;?></td>
										<td>
											<?php
											if($doc_filename=="")
											{
												echo "-";
											}
											else
											{
												?><a href="announcement/<?php echo $doc_filename?>" target="blank">CLICK HERE</a><?php
											}
											?>
										</td>
										<td><?php echo $ann_description;?></td>
										<td>
											<?php
											if($ann_added_id==$cid)
											{
												//~ echo $ann_added_id;
												?>
												<div class="dropdown">
													<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
														<i class="dw dw-more"></i>
													</a>
													<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
														<a class="dropdown-item" href="javascript:(0)" data-id="<?php echo $ann_id; ?>" onclick='<?php echo "hodi(\"$ann_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-edit2" aria-hidden="true"></i> Edit</a>
														<a class="dropdown-item" href="announcement.php?delete=<?php echo $ann_id;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="dw dw-delete-3"></i> Delete</a>
													</div>
												</div>
												<?php
											}
											else
											{
												if($_SESSION['SESS_WHO']=='SUPER_ADMIN' || $_SESSION['SESS_WHO']=='ADMIN')
												{
												?>
												<div class="dropdown">
													<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
														<i class="dw dw-more"></i>
													</a>
													<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
														<a class="dropdown-item" href="javascript:(0)" data-id="<?php echo $ann_id; ?>" onclick='<?php echo "hodi(\"$ann_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-edit2" aria-hidden="true"></i> Edit</a>
														<a class="dropdown-item" href="announcement.php?delete=<?php echo $ann_id;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="dw dw-delete-3"></i> Delete</a>
													</div>
												</div>
												<?php
												}
												else
												{
													echo "-";
												}
											}
											?>
										</td>
									</tr>
									<?php
									$i++;
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
				<!-- Export Datatable End -->
			</div>
			<?php include("includes/footer.php");?>
		</div>

	<!-- ADD MODAL-->
	<div class="modal fade" id="small-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Announcement</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<form method="POST" action="" enctype="multipart/form-data">
					<div class="modal-body">
						<div class="row"> 
							<div class="col-md-6">
								<div class="form-group">
									<label>Enter the Date<span class="text-danger">*</span></label> 
									<input class="form-control" name="date" id="date" type="date" required>
								</div>
								<div class="form-group">
									<label>Enter the Title<span class="text-danger">*</span></label>
									<input class="form-control" name="title" id="title" type="text" placeholder="Enter the Title" maxlength="50" required>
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
										<option value='' selected="selected">Please select</option>
										<option value="all">Common to All</option>
										<?php
										$dept_q=mysqli_query($con,"select * from department_type_mmp where dept_status='1'");
										while($lil=mysqli_fetch_assoc($dept_q))
										{
											?><option value="<?php echo $lil['dept_name'];?>"><?php echo $lil['dept_name'];?></option><?php
										}
										?>
									</select>
								</div>
							</div>
						</div>
						<div class="form-group">
							<label>Description</label>
							<textarea class="form-control" name="description"></textarea>
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" name="submit" class="btn btn-primary">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	<!-- EDIT MODAL-->
	<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="myLargeModalLabel">Update Announcements</h4>
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
				</div>
				<div id="modal-body"></div>
			</div>
		</div>
	</div>

	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<!-- buttons for Export datatable -->
	<script src="src/plugins/datatables/js/dataTables.buttons.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.print.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.html5.min.js"></script>
	<script src="src/plugins/datatables/js/buttons.flash.min.js"></script>
	<script src="src/plugins/datatables/js/pdfmake.min.js"></script>
	<script src="src/plugins/datatables/js/vfs_fonts.js"></script>
	<!-- Datatable Setting js -->
	<script src="vendors/scripts/datatable-setting.js"></script></body>
	<!-- Sweetalert 2 -->
<script src="assets/plugins/sweetalert/sweetalert2.all.min.js"></script>
<script src="assets/plugins/sweetalert/sweetalerts.min.js"></script>

<script>
	$(function(){
			
			<?php if ($added==1){?>
				Swal.fire({
					title: 'Created Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "announcement.php";
				});
			<?php }else if($added==2){ ?>
				
				Swal.fire({
					title: 'Oops!Data Not Entered',
					//~ text: 'Data Not Entered successfully!',
					icon: 'error'
				}).then(function() {
					// window.location = "vendor.php";
				});
				<?php
			 }
			 $added=0;
			 ?>
		 });
</script>
<script>
	$(function(){
			
			<?php if ($deleted==1){?>
				Swal.fire({
					title: 'Deleted Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "announcement.php";
				});
			<?php }else if($deleted==2){ ?>
				
				Swal.fire({
					title: 'Oops!Data Not Entered',
					//~ text: 'Data Not Entered successfully!',
					icon: 'error'
				}).then(function() {
					// window.location = "vendor.php";
				});
				<?php
			 }
			 $deleted=0;
			 ?>
		 });
</script>
<script>
	$(function(){
			
			<?php if ($update_ay==1){?>
				Swal.fire({
					title: 'Updated Successfully!',
					//~ text: 'Expenses add successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "announcement.php";
				});
			<?php }else if($update_ay==2){ ?>
				
				Swal.fire({
					title: 'Status Updated Successfully',
					//~ text: 'Data Not Entered successfully!',
					icon: 'success'
				}).then(function() {
					window.location = "announcement.php";
				});
				<?php
			 }else if($update_ay==3){ ?>
				
				Swal.fire({
					title: 'Ooops.. Data Not Entered...!',
					//~ text: 'Data Not Entered successfully!',
					icon: 'error'
				}).then(function() {
					// window.location = "vendor.php";
				});
				<?php
			 }
			 $update_ay=0;
			 ?>
		 });
</script>
<script>
function hodi(id)
{
	//	alert(id);
		$.ajax({
            type : 'post',
            url : 'edit_announcement.php', //Here you will fetch records 
            data :  'edit_id='+ id, //Pass $id
            success : function(data){
            $('#modal-body').html(data);//Show fetched data from database
            }
        });
}
</script>
</html>
