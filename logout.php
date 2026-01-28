<?php
	session_start();
	require_once('config.php');
	// $remove_user_id=$_SESSION['SESS_COURSE'];
  $remove_user_id=$_SESSION['SESS_MEMBER_ID'];
	$who=$_SESSION['SESS_WHO'];

  if($who=='STUDENT'){
    $remove=mysqli_query($con,"DELETE FROM `user_active_tokens` WHERE user_id='$remove_user_id' and who='$who'");

    if($remove){
      unset($_SESSION['SESS_MEMBER_ID']);
    header("location: index.php?status=2");
    exit();
    }

  }else{
    unset($_SESSION['SESS_MEMBER_ID']);
    header("location: index.php?status=2");
    exit();
    ?>
    <script>alert("Please check it not remove fcm token");</script>
    <?php
  }
  
?>
