<?php
include('config.php');
include('a_authenticate.php');
include('idtoname.php');


$empid = $_GET['empid'];
$random = $_GET['random'];
$date = $_GET['date'];
$reciptno = $_GET['reciptno'];

// EMPLYEES
$emp_q=mysqli_query($con,"select * from employees_mmp where emp_id='$empid'");
while($getyo=mysqli_fetch_assoc($emp_q))
{
	$emp_dept_id=$getyo['emp_dept_id'];
	$emp_type_id=$getyo['emp_type_id'];
	$emp_eid=$getyo['emp_eid'];
	$emp_name=$getyo['emp_name'];
	$emp_gender=$getyo['emp_gender'];
	$emp_email=$getyo['emp_email'];
	$emp_mobile=$getyo['emp_mobile'];
	$emp_designation=$getyo['emp_designation'];
	$emp_pan=$getyo['emp_pan'];
	$emp_pf=$getyo['emp_pf'];
	$emp_aadhaar=$getyo['emp_aadhaar'];
	$emp_esic_no=$getyo['emp_esic_no'];
	$emp_bank_acc_no=$getyo['emp_bank_acc_no'];
	
	$query_attendance=mysqli_query($con,"select * from attendance_p_a_mmp where a_e_id='$empid' and a_date='$date'");

	$query_leave=mysqli_query($con,"select * from leave_applied_mmp where la_emp_id='$empid' and la_start_date='$date'");

	$total_count=0;
	$query_leave_bal=mysqli_query($con,"select * from new_leave_assign_mmp where l_assign_e_id='$empid'");
	while($toto=mysqli_fetch_assoc($query_leave_bal))
	{
		$total_balance=$toto['l_assign_count'];
		$total_count=$total_count+$total_balance;
		
		$query_leave_1=mysqli_query($con,"select la_total from leave_applied_mmp where la_emp_id='$empid' and la_status='1'");
	}
}


?>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<title>HRMS | View Payslip</title>

	<!-- Favicon -->

      <style>
      /* NOTE: The styles were added inline because Prefixfree needs access to your styles and they must be inlined if they are on local disk! */
      body {
<!--
  background: rgb(204,204,204); 
-->
}
page {
  background: white;
  display: block;
  margin: 0 auto;
  #margin-bottom: 0.5cm;
  font: 12pt "Arial";

    overflow: hidden;

# box-shadow: 0 0 0.5cm rgba(0,0,0,0.5);
# border:1px solid #000;

}
page[size="A4"] {  
  width: 21cm;
#  height: 29.7cm; 
}
page[size="A4"][layout="portrait"] {
  width: 29.7cm;
  height: 21cm;  
}
page[size="A3"] {
  width: 29.7cm;
  height: 42cm;
}
page[size="A3"][layout="portrait"] {
  width: 42cm;
  height: 29.7cm;  
}
page[size="A5"] {
  width: 14.8cm;
  height: 21cm;
}
page[size="A5"][layout="portrait"] {
  width: 21cm;
  height: 14.8cm;  
}
@media print {
  body, page {
    margin: 0;
    box-shadow: 0;
  }
}

td{
	padding: 0.5em;
#	border:1px solid #000;
	font-size:0.9em;
	line-height:2em;
}
@media print {
  #printPageButton {
    display: none;
  }
    </style>
<script>
function myFunction() {
    window.print();
}
</script>
</head>
<body>
	<script>
	function myFunction() {
		window.print();
	}
	</script>

	
	
<page size="A4">
    
	<div style="margin:0 auto;#height:80%;width:100%;">
		<table style="width:100%;border-collapse: collapse;margin:0 auto;none;text-align:center;border-bottom:1px solid #000;">
		<tr>
			<td><img src="vendors/images/hrms-high-resolution-logo-transparent.png" style="width:100px;" /></td>
			<td style="text-align:left;">
				<span style="font-size:1.5em;font-weight:bold;color:#1a2e46;">AR TECHNOLOGIES & SERVICES</span><br />
				Plot No 16, Hootagalli Industrial Area, KRS Main Road,<br />
				Hootagalli, Mysore, Karnataka 570018<br />
				Email : hr@ar.com
			</td>
		</tr>
		</table>
		<table style="width:100%;border-collapse: collapse;margin:0 auto;none;text-align:center;">
		<tr>
			
			<td>
			<span style="font-size:1.2em;font-weight:bold;">Receipt No <?php echo $reciptno;?></span><br>
			<span style="font-size:1.2em;font-weight:bold;">Pay Slip For the Month of <?php echo date("F Y",strtotime($date));?></span>
			</td>
		</tr>
		</table>



		<table style="width:100%;border-collapse: collapse;margin:0 auto;none;">
		<tr>
			<td>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:left;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:35%;border-top:none;"><b>Name : </b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:65%;border-top:none;"><b><?php echo $emp_name; ?></b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:right;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:35%;border-top:none;"><b>Bank A/C No: </b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:65%;border-top:none;text-align:right;"><b><?php echo $emp_bank_acc_no; ?></b></td>
						</tr>
				</table>
				
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:left;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:35%;border-top:none;"><b>Designation: </b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:65%;border-top:none;"><b><?php echo $emp_designation; ?></b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:right;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:65%;border-top:none;"><b>No of Days Worked: </b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:35%;border-top:none;text-align:right;"><b> <?php echo mysqli_num_rows($query_attendance); ?> </b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:left;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:35%;border-top:none;"><b>Employee ID: </b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:65%;border-top:none;"><b><?php echo $emp_eid; ?></b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:right;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:65%;border-top:none;"><b>Leaves Availed this Month: </b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:35%;border-top:none;text-align:right;"><b> <?php echo mysqli_num_rows($query_leave); ?></b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:left;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:35%;border-top:none;"><b>PAN No: </b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:65%;border-top:none;"><b><?php echo $emp_pan; ?></b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:right;">
						<tr>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:35%;border-top:none;"><b> Balance Leaves:</b></td>
						<td style="#border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:65%;border-top:none;text-align:right;"><b> <?php echo $total_count-mysqli_num_rows($query_leave_1); ?> </b></td>
						</tr>
				</table>
				



			</td>
		</tr>
		</table>


		<table style="width:100%;border-collapse: collapse;margin:0 auto;none;">
		<tr>
			<td>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:left;">
					<tr>
						<th style="border:1px solid #000;padding:0.1em;#text-align:left;width:50%;">Earnings (A)</th>
						<th style="border:1px solid #000;padding:0.1em;#text-align:left;width:50%;">Amount (&#8377;)</th>
					</tr>
					<?php
					
					$getall=mysqli_query($con,"select *,sm.sm_name as sm_name from salary_mmp as s join salary_setting_mmp as ss on s.s_ss_id=ss.ss_id join salary_master_mmp as sm on ss.ss_sm_id=sm.sm_id where s.s_eid='$empid' AND s.s_random='$reciptno' AND sm.sm_status='1' order by sm.sm_id ASC");
					//~ $getall=mysqli_query($con,"SELECT * FROM salary_mmp where s_random='$reciptno' AND s_eid='$empid' order by s_id ASC");
					$totalearn = 0;
					while($getch=mysqli_fetch_assoc($getall))
					{
						$s_id=$getch['s_id'];
						$s_e_id=$getch['s_eid'];
						$s_ss_id=$getch['s_ss_id'];
						$s_date_month=$getch['s_date_month'];
						$s_amount=$getch['s_amount'];
						$sm_name=$getch['sm_name'];

						//~ $ss_q=mysqli_query($con,"select * from salary_setting_mmp where ss_id='$s_ss_id'");
						//~ while($po=mysqli_fetch_assoc($ss_q))
						//~ {
							//~ $ss_sm_id=$po['ss_sm_id'];
						//~ }

						//~ $sm_q=mysqli_query($con,"select * from salary_master_mmp where sm_id='$ss_sm_id' AND sm_status='1'");
						//~ while($ppo=mysqli_fetch_assoc($sm_q))
						//~ {
							//~ $sm_name=$ppo['sm_name'];
						//~ }
						
						
						?>
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;"><?php echo $sm_name; ?></td>
						<td style="border:1px solid #000;padding:0.1em 0.5em 0.1em 0.5em;width:50%;text-align:right;"><?php echo $s_amount; ?></td>
						</tr>
						<?php
						$totalearn = $totalearn + $s_amount;
					}
					?>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:right;">
					<tr>
						<th style="border:1px solid #000;padding:0.1em;border-left:none;width:50%;#text-align:left;">Deductions (B)</th>
						<th style="border:1px solid #000;padding:0.1em;width:50%;#text-align:left;">Amount (&#8377;)</th>
					</tr>
					<?php
					$getall=mysqli_query($con,"select *,sm.sm_name as sm_name from salary_mmp as s join salary_setting_mmp as ss on s.s_ss_id=ss.ss_id join salary_master_mmp as sm on ss.ss_sm_id=sm.sm_id where s.s_eid='$empid' AND s.s_random='$reciptno' AND sm.sm_status='2' order by sm.sm_id ASC");
					//~ $getall=mysqli_query($con,"SELECT * FROM salary_mmp where s_random='$reciptno' AND s_eid='$empid' order by s_id ASC");
					$totalded = 0;
					while($getch=mysqli_fetch_assoc($getall))
					{
						$s_id=$getch['s_id'];
						$s_e_id=$getch['s_eid'];
						$s_ss_id=$getch['s_ss_id'];
						$s_date_month=$getch['s_date_month'];
						$s_amount=$getch['s_amount'];
						$sm_name=$getch['sm_name'];
						?>
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:50%;"><?php echo $sm_name; ?></td>
						<td style="border:1px solid #000;padding:0.1em 0.5em 0.1em 0.5em;width:50%;text-align:right;"><?php echo $s_amount; ?></td>
						</tr>
						<?php
						$totalded = $totalded + $s_amount;
					}
					?>
					<?php
					for($zz=0;$zz<5;$zz++)
					{
						?>
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:50%;">-</td>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;">-</td>
						</tr>
						<?php
					}
					?>

				</table>
				
				
				
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:left;">
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;border-top:none;"><b>Gross Salary</b></td>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;border-top:none;text-align:right;"><b>&#8377;<?php echo $totalearn; ?></b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:right;">
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:50%;border-top:none;"><b>Total Deductions</b></td>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;border-top:none;text-align:right;"><b>&#8377;<?php echo $totalded; ?></b></td>
						</tr>
				</table>
				
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:left;">
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;border-top:none;"><b>Net Salary (A-B)</b></td>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;border-top:none;text-align:right;"><b>&#8377;<?php echo $totalearn-$totalded; ?></b></td>
						</tr>
				</table>
				<table style="width:50%;border-collapse: collapse;margin:0 auto;none;float:right;">
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-left:none;width:50%;border-top:none;"><b> - </b></td>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;width:50%;border-top:none;"><b> - </b></td>
						</tr>
				</table>
				
				<table style="width:100%;border-collapse: collapse;margin:0 auto;none;float:left;">
						<tr>
						<td style="border:1px solid #000;padding:0.1em 0.1em 0.1em 0.5em;border-top:none;width:100%;"><b>Net Pay in Words : Rupees <?php echo convertToIndianCurrency($totalearn-$totalded); ?> Only</b></td>
						
						</tr>
				</table>


			</td>
		</tr>
		</table>

		<table style="width:100%;border-collapse: collapse;margin:0 auto;none;text-align:center;">
		<tr>
			
			<td>
			<span style="font-size:0.8em;font-weight:bold;">This is a computer-generated Payslip, hence no signature required.</span>
			</td>
		</tr>
		</table>

	</div>
</page>
	
	
</body>
</html>

<?php

function convertToIndianCurrency($number) {
    $no = round($number);
    $decimal = round($number - ($no = floor($number)), 2) * 100;    
    $digits_length = strlen($no);    
    $i = 0;
    $str = array();
    $words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',
        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',
        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',
        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',
        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',
        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',
        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',
        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',
        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety');
    $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
    while ($i < $digits_length) {
        $divider = ($i == 2) ? 10 : 100;
        $number = floor($no % $divider);
        $no = floor($no / $divider);
        $i += $divider == 10 ? 1 : 2;
        if ($number) {
            $plural = (($counter = count($str)) && $number > 9) ? '' : null;            
            $str [] = ($number < 21) ? $words[$number] . ' ' . $digits[$counter] . $plural : $words[floor($number / 10) * 10] . ' ' . $words[$number % 10] . ' ' . $digits[$counter] . $plural;
        } else {
            $str [] = null;
        }  
    }
    
    $Rupees = implode(' ', array_reverse($str));
    $paise = ($decimal) ? "and " . ($words[$decimal - $decimal%10]) ." " .($words[$decimal%10])  : '';
    if($paise!="")
    {
		return ($Rupees ? $Rupees.'  ' : '') . $paise . "Paise Only";
	}
	else
	{
		return ($Rupees ? $Rupees.'  ' : '');
	}
}
?>


