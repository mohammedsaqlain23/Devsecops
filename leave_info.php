<?php
include("config.php");
include("a_authenticate.php");

//date range
if(isset($_POST['d_id'])){
  $d_id=$_POST['d_id'];
  $str="";
  if($d_id=="1")
  {
    $str="<input type='date' name='s_date' class='form-control' value='' required />";

  }
  else if($d_id=="2")
  {
    $str="<label>Start date</label>
    <input type='date' name='s_date' class='form-control' value='' required />
    <label>End date</label>
    <input type='date' name='e_date' class='form-control' value='' required />";
  }
  else
  {
	$str="<input type='date' name='s_date' class='form-control' value='' required />";  
  }
 // else{
  //  $str="<label>Start date and time</label>
   // <input type='datetime-local' name='s_date' class='form-control' value=''/>
   // <label>End date and time</label>
   // <input type='datetime-local' name='e_date' class='form-control' value=''/>";
 // }

  $response1 = array(
    'str' => $str,
  );

  // Return the response as JSON
  echo json_encode($response1);
}
?>
