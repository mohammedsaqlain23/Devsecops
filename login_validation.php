<?php
	session_start();
	require_once('config.php');
	// include('idtoname.php');

	function clean($str) {
		// $str = @trim($str);
		// if(get_magic_quotes_gpc()) {
		// 	$str = stripslashes($str);
		// }
		// return mysqli_real_escape_string($con,$str);
	}
	
	// echo"<pre>";
	// print_r($_POST);
	// echo"</pre>";
	// exit;

	$login = ($_POST['f_username']);
	$password = ($_POST['f_password']);
	//~ $role=$_POST['role'];
	$fcm=$_POST['fcm'];


	if($login=="mdmaaz2127@gmail.com")
	{
		//~ echo "SELECT * FROM admin_users_mmp WHERE au_email='$login' AND au_password='$password' AND au_status='1'";
		//~ exit();
		$qry1=mysqli_query($con,"SELECT * FROM admin_users_mmp WHERE au_email='$login' AND au_password='$password' AND au_status='1'");
		if(mysqli_num_rows($qry1)>0) 
		{
			session_regenerate_id();
			$member1 = mysqli_fetch_assoc($qry1);
			$_SESSION['SESS_MEMBER_ID'] = $member1['au_id'];
			$_SESSION['SESS_NAME'] = $member1['au_name'];
			$_SESSION['SESS_EMAIL'] = $member1['au_email'];
			$_SESSION['SESS_WHO'] = "SUPER_ADMIN";
			header("location: dashboard.php?first_time=1");
		}
		else 
		{
			header("location: index.php?status=0");
			exit();
		}
		
	}
	elseif($log!="mdmaaz2127@gmail.com")
	{
		echo "SELECT * FROM employees_mmp WHERE emp_email='$login' AND emp_password='$password' AND emp_status='1'";
		
		$qry1=mysqli_query($con,"SELECT * FROM employees_mmp WHERE emp_email='$login' AND emp_password='$password' AND emp_status='1'");
		if(mysqli_num_rows($qry1)>0) 
		{
			if(mysqli_num_rows($qry1) == 1) 
			{
				session_regenerate_id();
				$member1 = mysqli_fetch_assoc($qry1);
				$_SESSION['SESS_MEMBER_ID'] = $member1['emp_id'];
				$_SESSION['SESS_NAME'] = $member1['emp_name'];
				$_SESSION['SESS_EMAIL'] = $member1['emp_email'];
				$_SESSION['SESS_WHO'] = "EMP";
				header("location: dashboard.php?first_time=1");
			}
			else 
			{
				header("location: index.php?status=0");
				exit();
			}
		}
		else
		{
			?><script>alert('Oops..! Account is In-Active Contact Admin..');window.location.href='index.php';</script><?php
		}
	}
	else
	{
		header("location: index.php?status=0");
		exit();
	}
?>
