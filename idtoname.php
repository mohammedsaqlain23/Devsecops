<?php
function idtoname($tablename,$idfieldname,$idfieldvalue,$fetchfield,$con_temp)
{
	$queryg = mysqli_query($con_temp,"select * from $tablename where $idfieldname = '$idfieldvalue'");
	//$queryg = mysql_query("select * from $tablename where $idfieldname = $idfieldvalue");
	if(mysqli_num_rows($queryg)>0)
	{
	while($fetchg = mysqli_fetch_assoc($queryg))
	{
		$returnvalue = $fetchg[$fetchfield];
	}
	return $returnvalue;
	}
	else
	{
		$returnvalue = "!!";
		return $returnvalue;
	}
}

?>
