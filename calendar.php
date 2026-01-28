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

// THIS IS SCRIPT FOR CALENDATR
$get_date="";
$get_for_fileter_array =[];
$select = "SELECT * FROM calendar_mmp where c_status='1'";

$stmt =mysqli_query($con,$select);
// $events = mysqli_fetch_assoc($stmt);
if (mysqli_num_rows($stmt)>0) 
{
    while ($events = mysqli_fetch_assoc($stmt)) 
    {
        $ac_title = $events['c_title'];
        $s_date = $events['c_start_date'];
        $e_date = $events['c_end_date'];
        if ($get_for_fileter_array=='null') 
        {
            $get_for_fileter_array =array(
              "ac_title"=>$ac_title,
              "st_date"=>$s_date,
              "en_date"=>$e_date
            );
        } else {
            array_push($get_for_fileter_array, array(
              "ac_title"=>$ac_title,
              "st_date"=>$s_date,
              "en_date"=>$e_date

            ));
        }
    }
}

if(isset($_POST['submit']))
{
	$c_s_date=$_POST['c_s_date'];
	$c_title=$_POST['c_title'];
	$c_e_date=$_POST['c_e_date'];
	$c_desc=$_POST['c_desc'];
	$calendar_q=mysqli_query($con,"INSERT INTO `calendar_mmp`(`c_id`, `c_start_date`, `c_end_date`, `c_title`, `c_description`, `c_status`, `c_created_at`) 
	VALUES ('0','$c_s_date','$c_e_date','$c_title','$c_desc','1','$today')");
	if($calendar_q)
	{
		$added=1;
	}
	else
	{
		$added=2;
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<!-- Basic Page Info -->
	<meta charset="utf-8">
	<title>HRMS | Calendar</title>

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
	<link rel="stylesheet" type="text/css" href="src/plugins/fullcalendar/fullcalendar.css">
	<link rel="stylesheet" type="text/css" href="vendors/styles/style.css">

</head>
<body>
	<?php

	include("includes/header.php");
	include("includes/sidebar.php");
	?>

	<div class="main-container">
		<div class="pd-ltr-20 ">
			<div class="min-height-200px">
				<div class="page-header">
					<div class="row">
						<div class="col-md-6 col-sm-12">
							<div class="title">
								<h4>Calendar</h4>
							</div>
							<nav aria-label="breadcrumb" role="navigation">
								<ol class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.html">Home</a></li>
									<li class="breadcrumb-item active" aria-current="page">Calendar</li>
								</ol>
							</nav>
						</div>
						<div class="col-md-6 col-sm-12 text-right">
							<button class="btn btn-primary" data-toggle="modal" data-target="#small-modal">Add Holiday</button>
							<button class="btn btn-info" data-toggle="modal" data-target="#view-modal">View Holiday</button>
						</div>
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-xl-4 mb-30">
					<div class="card-box height-100-p pd-20" id="external-events">
						<table class="table hover">
								<thead>
									<tr>
										<th>Start Date</th>
										<th>End Date</th>
										<th>Title</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$i=1;
									$calendar_fetch_q=mysqli_query($con,"select * from calendar_mmp where c_status='1'");
									while($cfg=mysqli_fetch_assoc($calendar_fetch_q))
									{
										$c_id=$cfg['c_id'];
										$c_start_date=$cfg['c_start_date'];
										$c_end_date=$cfg['c_end_date'];
										$c_title=$cfg['c_title'];
										$c_description=$cfg['c_description'];
										$c_status=$cfg['c_status'];
										$c_created_at=$cfg['c_created_at'];
										?>
										<tr>
											<td><?php echo $c_start_date;?></td>
											<td><?php echo $c_end_date;?></td>
											<td><?php echo $c_title;?></td>
											<td><?php echo $c_description;?></td>
										</tr>
										<?php
										$i++;
									}
									?>
								</tbody>
							</table>
					</div>
				</div>
				<div class="col-xl-8 mb-30">
					<div class="card-box height-100-p pd-20">
						<div class="calendar-wrap">
							<div id="calendar"></div>
						</div>
					</div>
				</div>
			</div>
			
			<?php include("includes/footer.php");?>
		</div>
		
		<!-- ADD MODAL-->
		<div class="modal fade" id="small-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="myLargeModalLabel">Holiday</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					</div>
					<form method="POST" action="" enctype="multipart/form-data">
						<div class="modal-body">
							<div class="row"> 
								<div class="col-md-6">
									<div class="form-group">
										<label>Start Date<span class="text-danger">*</span></label> 
										<input class="form-control" type="date" name="c_s_date" required>
									</div>
									<div class="form-group">
										<label>Title<span class="text-danger">*</span></label>
										<input class="form-control" type="text" name="c_title" placeholder="Enter the Title" required>
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label>End Date<span class="text-danger">*</span></label>
										<input class="form-control" type="date" name="c_e_date" required>
									</div>
								</div>
							</div>
							<div class="form-group">
								<label>Description</label>
								<textarea class="form-control" name="c_desc"></textarea>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" name="submit" class="btn btn-primary">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>
		
		<!-- View MODAL-->
		<div class="modal fade" id="view-modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-centered">
				<div class="modal-content">
					<div class="modal-header">
						<h4 class="modal-title" id="myLargeModalLabel">Holiday</h4>
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
					</div>
					<div class="pb-20">
						<table class="table hover multiple-select-row data-table-export nowrap">
							<thead>
								<tr>
									<th>Sl.No</th>
									<th>Start Date</th>
									<th>End Date</th>
									<th>Title</th>
									<th>Description</th>
									<th>Status</th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
								$i=1;
								$calendar_fetch_q=mysqli_query($con,"select * from calendar_mmp");
								while($cfg=mysqli_fetch_assoc($calendar_fetch_q))
								{
									$c_id=$cfg['c_id'];
									$c_start_date=$cfg['c_start_date'];
									$c_end_date=$cfg['c_end_date'];
									$c_title=$cfg['c_title'];
									$c_description=$cfg['c_description'];
									$c_status=$cfg['c_status'];
									$c_created_at=$cfg['c_created_at'];
									?>
									<tr>
										<td><?php echo $i;?></td>
										<td><?php echo $c_start_date;?></td>
										<td><?php echo $c_end_date;?></td>
										<td><?php echo $c_title;?></td>
										<td><?php echo $c_description;?></td>
										<td>
											<?php
											if($c_status==1)
											{
												?><span class="badge badge-pill badge-success">Active</span><?php
											}
											else
											{
												?><span class="badge badge-pill badge-danger">In-Active</span><?php
											}
											?>
										</td>
										<td>
											<div class="dropdown">
												<a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle" href="#" role="button" data-toggle="dropdown">
													<i class="dw dw-more"></i>
												</a>
												<div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list">
													<a class="dropdown-item" href="javascript:(0)" data-id="<?php echo $c_id; ?>" onclick='<?php echo "hodi(\"$c_id\")"; ?>' data-toggle="modal" data-target="#edit"><i class="icon-copy dw dw-edit2" aria-hidden="true"></i> Edit</a>
													<a class="dropdown-item" href="income.php?delete=<?php echo $c_id;?>" onclick="return confirm('Are You Sure Want To Delete..!')"><i class="dw dw-delete-3"></i> Delete</a>
												</div>
											</div>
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
			</div>
		</div>
		
	</div>
	<!-- js -->
	<script src="vendors/scripts/core.js"></script>
	<script src="vendors/scripts/script.min.js"></script>
	<script src="vendors/scripts/process.js"></script>
	<script src="vendors/scripts/layout-settings.js"></script>
	<script src="src/plugins/fullcalendar/fullcalendar.min.js"></script>
	<script src="vendors/scripts/calendar-setting.js"></script>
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
	<script src="vendors/scripts/datatable-setting.js"></script>
	
	<script>
	  $(function () {

		/* initialize the external events
		 -----------------------------------------------------------------*/
		function ini_events(ele) {
		  ele.each(function () {

			// create an Event Object (https://fullcalendar.io/docs/event-object)
			// it doesn't need to have a start or end
			var eventObject = {
			  title: $.trim($(this).text()) // use the element's text as the event title
			}

			// store the Event Object in the DOM element so we can get to it later
			$(this).data('eventObject', eventObject)

			// make the event draggable using jQuery UI
			$(this).draggable({
			  zIndex        : 1070,
			  revert        : true, // will cause the event to go back to its
			  revertDuration: 0  //  original position after the drag
			})

		  })
		}

		ini_events($('#external-events div.external-event'))

		/* initialize the calendar
		 -----------------------------------------------------------------*/
		//Date for the calendar events (dummy data)
		var date = new Date()
		var d    = date.getDate(),
			m    = date.getMonth(),
			y    = date.getFullYear()

		var Calendar = FullCalendar.Calendar;
		var Draggable = FullCalendar.Draggable;

		var containerEl = document.getElementById('external-events');
		var checkbox = document.getElementById('drop-remove');
		var calendarEl = document.getElementById('calendar');

		// initialize the external events
		// -----------------------------------------------------------------

		new Draggable(containerEl, {
		  itemSelector: '.external-event',
		  eventData: function(eventEl) {
			return {
			  title: eventEl.innerText,
			  backgroundColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
			  borderColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
			  textColor: window.getComputedStyle( eventEl ,null).getPropertyValue('color'),
			};
		  }
		});

		var calendar = new Calendar(calendarEl, {
		  headerToolbar: {
			left  : 'prev,next today',
			center: 'title',
			right : 'dayGridMonth,timeGridWeek,timeGridDay'
		  },
		  themeSystem: 'bootstrap',
		  //Random default events
		  events: [
			<?php for ($i=0;$i<count($get_for_fileter_array);$i++) { ?>
					{
						title: '<?php echo $get_for_fileter_array[$i]['ac_title']; ?>',
						start: '<?php echo $get_for_fileter_array[$i]['st_date']; ?>',
						end: '<?php echo $get_for_fileter_array[$i]['en_date'];?>'+" 20:00:00",
						backgroundColor: 'red', //red
						borderColor    : 'RED' //red
					},
				  <?php } ?>
		  ],
		  editable  : false,
		  droppable : false, // this allows things to be dropped onto the calendar !!!
		  drop      : function(info) {
			// is the "remove after drop" checkbox checked?
			if (checkbox.checked) {
			  // if so, remove the element from the "Draggable Events" list
			  info.draggedEl.parentNode.removeChild(info.draggedEl);
			}
		  }
		});

		calendar.render();
		// $('#calendar').fullCalendar()

		/* ADDING EVENTS */
		var currColor = '#3c8dbc' //Red by default
		// Color chooser button
		$('#color-chooser > li > a').click(function (e) {
		  e.preventDefault()
		  // Save color
		  currColor = $(this).css('color')
		  // Add color effect to button
		  $('#add-new-event').css({
			'background-color': currColor,
			'border-color'    : currColor
		  })
		})
		$('#add-new-event').click(function (e) {
		  e.preventDefault()
		  // Get value and make sure it is not null
		  var val = $('#new-event').val()
		  if (val.length == 0) {
			return
		  }

		  // Create events
		  var event = $('<div />')
		  event.css({
			'background-color': currColor,
			'border-color'    : currColor,
			'color'           : '#fff'
		  }).addClass('external-event')
		  event.text(val)
		  $('#external-events').prepend(event)

		  // Add draggable funtionality
		  ini_events(event)

		  // Remove event from text input
		  $('#new-event').val('')
		})
	  })
</script>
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
					window.location = "calendar.php";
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
</body>
</html>
