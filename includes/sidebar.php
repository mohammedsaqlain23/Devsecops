<!-- THIS IS FOR SIDEBAR SELECTED TO SHOW ON WHICH PAGE IS THE USER **PASHA CODE -->
	<?php 
		$directoryURI = $_SERVER['REQUEST_URI'];
		$path = parse_url($directoryURI, PHP_URL_PATH);
		$components = explode('/', $path);
		 $last_part = end($components);
	?><!-- ./END OF CODE-->
	<div class="right-sidebar">
		<div class="sidebar-title">
			<h3 class="weight-600 font-16 text-blue">
				Layout Settings
				<span class="btn-block font-weight-400 font-12">User Interface Settings</span>
			</h3>
			<div class="close-sidebar" data-toggle="right-sidebar-close">
				<i class="icon-copy ion-close-round"></i>
			</div>
		</div>
		<div class="right-sidebar-body customscroll">
			<div class="right-sidebar-body-content">
				<h4 class="weight-600 font-18 pb-10">Header Background</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a href="javascript:void(0);" class="btn btn-outline-primary header-white active">White</a>
					<a href="javascript:void(0);" class="btn btn-outline-primary header-dark">Dark</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
				<div class="sidebar-btn-group pb-30 mb-10">
					<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-light ">White</a>
					<a href="javascript:void(0);" class="btn btn-outline-primary sidebar-dark active">Dark</a>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
				<div class="sidebar-radio-group pb-10 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-1" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-1" checked="">
						<label class="custom-control-label" for="sidebaricon-1"><i class="fa fa-angle-down"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-2" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-2">
						<label class="custom-control-label" for="sidebaricon-2"><i class="ion-plus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebaricon-3" name="menu-dropdown-icon" class="custom-control-input" value="icon-style-3">
						<label class="custom-control-label" for="sidebaricon-3"><i class="fa fa-angle-double-right"></i></label>
					</div>
				</div>

				<h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
				<div class="sidebar-radio-group pb-30 mb-10">
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-1" name="menu-list-icon" class="custom-control-input" value="icon-list-style-1" checked="">
						<label class="custom-control-label" for="sidebariconlist-1"><i class="ion-minus-round"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-2" name="menu-list-icon" class="custom-control-input" value="icon-list-style-2">
						<label class="custom-control-label" for="sidebariconlist-2"><i class="fa fa-circle-o" aria-hidden="true"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-3" name="menu-list-icon" class="custom-control-input" value="icon-list-style-3">
						<label class="custom-control-label" for="sidebariconlist-3"><i class="dw dw-check"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-4" name="menu-list-icon" class="custom-control-input" value="icon-list-style-4" checked="">
						<label class="custom-control-label" for="sidebariconlist-4"><i class="icon-copy dw dw-next-2"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-5" name="menu-list-icon" class="custom-control-input" value="icon-list-style-5">
						<label class="custom-control-label" for="sidebariconlist-5"><i class="dw dw-fast-forward-1"></i></label>
					</div>
					<div class="custom-control custom-radio custom-control-inline">
						<input type="radio" id="sidebariconlist-6" name="menu-list-icon" class="custom-control-input" value="icon-list-style-6">
						<label class="custom-control-label" for="sidebariconlist-6"><i class="dw dw-next"></i></label>
					</div>
				</div>

				<div class="reset-options pt-30 text-center">
					<button class="btn btn-danger" id="reset-settings">Reset Settings</button>
				</div>
			</div>
		</div>
	</div>

	<div class="left-side-bar">
		<div class="brand-logo" style="background-color:white;">
			<a href="dashboard.php">
				<img src="vendors/images/hrms-high-resolution-logo-transparent.png" alt="" class="dark-logo">
				<img src="vendors/images/hrms-high-resolution-logo-transparent.png" alt="" class="light-logo">
			</a>
			<div class="close-sidebar" data-toggle="left-sidebar-close">
				<i class="ion-close-round"></i>
			</div>
		</div>
		<div class="menu-block customscroll">
			<div class="sidebar-menu">
				<ul id="accordion-menu">
					<?php
					if($_SESSION['SESS_WHO']=='SUPER_ADMIN')
					{
						?>
					<!-- DASHBOARD -->
					<li>
						<a href="dashboard.php" class="dropdown-toggle no-arrow <?php if($last_part=="dashboard.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-house-1"></span><span class="mtext">Home</span></a>
					</li>

					<!-- EMPLOYEE --->
					<li class="<?php if($last_part=="employees.php" || $last_part=="salary.php" || $last_part=="leaves.php" || $last_part=="check_in_out.php"){ echo 'dropdown';}else{ echo "dropdown";} ?>">
						<a href="javascript:;" class="<?php if($last_part=="employees.php" || $last_part=="salary.php" || $last_part=="leaves.php" || $last_part=="check_in_out.php"){ echo 'dropdown-toggle';}else{ echo "dropdown-toggle";}?>"><span class="micon dw dw-user-11"></span><span class="mtext">Employees Details</span></a>
						<ul class="submenu">
							<li <?php if($last_part=="employees.php"){ echo 'active';}else{ echo "";} ?>><a href="employees.php">Employees</a></li>
							<li <?php if($last_part=="salary.php"){ echo 'active';}else{ echo "";} ?>><a href="salary.php">Salary</a></li>
							<li <?php if($last_part=="leaves.php"){ echo 'active';}else{ echo "";} ?>><a href="leaves.php">Leaves</a></li>
							<!--<li <?php if($last_part=="check_in_out.php"){ echo 'active';}else{ echo "";} ?>><a href="check_in_out.php">check in/out</a></li>-->
						</ul>
					</li>
					
					<!-- MASTERS --->
					<li class="<?php if($last_part=="m_gender.php" || $last_part=="m_department.php" || $last_part=="m_faculty_type.php" || $last_part=="m_leave_type.php" || $last_part=="m_salary_label.php" || $last_part=="m_expenses_c.php" || $last_part=="m_income_c.php"){ echo 'dropdown';}else{ echo "dropdown";} ?>">
						<a href="javascript:;" class="<?php if($last_part=="m_gender.php" || $last_part=="m_department.php" || $last_part=="m_faculty_type.php" || $last_part=="m_leave_type.php"|| $last_part=="m_salary_label.php" || $last_part=="m_expenses_c.php" || $last_part=="m_income_c.php"){ echo 'dropdown-toggle';}else{ echo "dropdown-toggle";}?>"><span class="micon dw dw-diagram"></span><span class="mtext">Masters</span></a>
						<ul class="submenu">
							<li <?php if($last_part=="m_gender.php"){ echo 'active';}else{ echo "";} ?>><a href="m_gender.php">Gender</a></li>
							<li <?php if($last_part=="m_department.php"){ echo 'active';}else{ echo "";} ?>><a href="m_department.php">Department</a></li>
							<li <?php if($last_part=="m_faculty_type.php"){ echo 'active';}else{ echo "";} ?>><a href="m_faculty_type.php">Employee Type</a></li>
							<li <?php if($last_part=="m_leave_type.php"){ echo 'active';}else{ echo "";} ?>><a href="m_leave_type.php">Leave Type</a></li>
							<li <?php if($last_part=="m_salary_label.php"){ echo 'active';}else{ echo "";} ?>><a href="m_salary_label.php">Salary</a></li>
							<li <?php if($last_part=="m_expenses_c.php"){ echo 'active';}else{ echo "";} ?>><a href="m_expenses_c.php">Expenses Category</a></li>
							<li <?php if($last_part=="m_income_c.php"){ echo 'active';}else{ echo "";} ?>><a href="m_income_c.php">Income Category</a></li>
						</ul>
					</li>

					<!-- CALENDAR -->
					<li>
						<a href="calendar.php" class="dropdown-toggle no-arrow <?php if($last_part=="calendar.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-calendar1"></span><span class="mtext">Calendar</span></a>
					</li>

					<!-- ATTENDANCE --->
					<li class="<?php if($last_part=="manual_attendance.php" || $last_part=="desktop_check.php" || $last_part=="mobile_check.php"){ echo 'dropdown';}else{ echo "dropdown";} ?>">
						<a href="javascript:;" class="<?php if($last_part=="manual_attendance.php" || $last_part=="desktop_check.php" || $last_part=="mobile_check.php"){ echo 'dropdown-toggle';}else{ echo "dropdown-toggle";}?>"><span class="micon dw dw-open-book"></span><span class="mtext">Attendace</span></a>
						<ul class="submenu">
							<li <?php if($last_part=="manual_attendance.php"){ echo 'active';}else{ echo "";} ?>><a href="manual_attendance.php">Manual Attendance</a></li>
							<li <?php if($last_part=="desktop_check.php"){ echo 'active';}else{ echo "";} ?>><a href="desktop_check.php">Desktop Check In/Out</a></li>
							<!--<li <?php if($last_part=="mobile_check.php"){ echo 'active';}else{ echo "";} ?>><a href="mobile_check.php">Mobile Check In/Out</a></li>-->
						</ul>
					</li>

					<!-- EXPENSES --->
					<li class="<?php if($last_part=="expenses.php" || $last_part=="income.php"){ echo 'dropdown';}else{ echo "dropdown";} ?>">
						<a href="javascript:;" class="<?php if($last_part=="expenses.php" || $last_part=="income.php"){ echo 'dropdown-toggle';}else{ echo "dropdown-toggle";}?>"><span class="micon dw dw-money-2"></span><span class="mtext">Expenses & Income</span></a>
						<ul class="submenu">
							<li <?php if($last_part=="expenses.php"){ echo 'active';}else{ echo "";} ?>><a href="expenses.php">Expenses</a></li>
							<li <?php if($last_part=="income.php"){ echo 'active';}else{ echo "";} ?>><a href="income.php">Income</a></li>
						</ul>
					</li>

					<!-- JOB AND INTERNSHIP --->
					<li class="<?php if($last_part=="job.php" || $last_part=="internship.php"){ echo 'dropdown';}else{ echo "dropdown";} ?>">
						<a href="javascript:;" class="<?php if($last_part=="expenses.php" || $last_part=="income.php"){ echo 'dropdown-toggle';}else{ echo "dropdown-toggle";}?>"><span class="micon dw dw-briefcase"></span><span class="mtext">Vacancies</span></a>
						<ul class="submenu">
							<li <?php if($last_part=="job.php"){ echo 'active';}else{ echo "";} ?>><a href="job.php">Job</a></li>
							<li <?php if($last_part=="internship.php"){ echo 'active';}else{ echo "";} ?>><a href="internship.php">Internship</a></li>
						</ul>
					</li>

					<!-- Announcement --->
					<li>
						<a href="announcement.php" class="dropdown-toggle no-arrow <?php if($last_part=="announcement.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-megaphone"></span><span class="mtext">Announcement</span></a>
					</li>
					<?php
					}
					if($_SESSION['SESS_WHO']=='EMP')
					{
						?>
						<!-- DASHBOARD -->
						<li>
							<a href="dashboard.php" class="dropdown-toggle no-arrow <?php if($last_part=="dashboard.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-house-1"></span><span class="mtext">Home</span></a>
						</li>

						<!-- ATTENDANCE MANAGEMENT -->
						<li>
							<a href="attendance_emp.php" class="dropdown-toggle no-arrow <?php if($last_part=="attendance_emp.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-open-book"></span><span class="mtext">Attendance</span></a>
						</li>

						<!-- Leave MANAGEMENT -->
						<li class="<?php if($last_part=="leave_emp.php" || $last_part=="apply_leave_emp.php"){ echo 'dropdown';}else{ echo "dropdown";} ?>">
							<a href="javascript:;" class="<?php if($last_part=="leave_emp.php" || $last_part=="apply_leave_emp.php"){ echo 'dropdown-toggle';}else{ echo "dropdown-toggle";}?>"><span class="micon dw dw-time-management"></span><span class="mtext">Leave Management</span></a>
							<ul class="submenu">
								<li <?php if($last_part=="leave_emp.php"){ echo 'active';}else{ echo "";} ?>><a href="leave_emp.php">Leave Details</a></li>
								<li <?php if($last_part=="apply_leave_emp.php"){ echo 'active';}else{ echo "";} ?>><a href="apply_leave_emp.php">Apply Leave</a></li>
							</ul>
						</li>

						<!-- CALENDAR -->
						<li>
							<a href="calendar.php" class="dropdown-toggle no-arrow <?php if($last_part=="calendar.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-calendar"></span><span class="mtext">Calendar</span></a>
						</li>

						<!-- SALARY MANAGEMENT -->
						<li>
							<a href="salary_emp.php" class="dropdown-toggle no-arrow <?php if($last_part=="salary_emp.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-invoice"></span><span class="mtext">Salary Management</span></a>
						</li>

						<!-- SALARY MANAGEMENT -->
						<li>
							<a href="refer.php" class="dropdown-toggle no-arrow <?php if($last_part=="refer.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-deal"></span><span class="mtext">Refer</span></a>
						</li>
						
						<!-- Announcement --->
						<li>
							<a href="announcement.php" class="dropdown-toggle no-arrow <?php if($last_part=="announcement.php"){ echo 'active';}else{ echo "";} ?>"><span class="micon dw dw-megaphone"></span><span class="mtext">Announcement</span></a>
						</li>
						<?php
					}
					?>
				</ul>
			</div>
		</div>
	</div>
	<div class="mobile-menu-overlay"></div>
