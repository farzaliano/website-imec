<?php 

session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}


// Inisialisasi
$current_grade_code = strtoupper($_POST['current_grade_code']);

$grade_code = strtoupper($_POST['update_grade_code']);

$grade_name = $_POST['update_grade_name'];


// DUPLICATE RECORD VALIDATION
if($current_grade_code != $grade_code)
{
	$query2 = "SELECT grade_code FROM grade_pendaftaran WHERE grade_code = ?";
	$params = array("s" , $grade_code);
	$result = queryRead($query2,$params);

	if($result>0)
	{
		echo "ERROR_GRADE_EXIST";
		return false;
	}
}

$query2 = "UPDATE grade_pendaftaran SET grade_code = ?, grade_name = ? WHERE grade_code = ?";
$params = array("sss" , $grade_code, $grade_name, $current_grade_code);
$result = queryExecute($query2,$params);


if($result!=0)
{
	echo "success";
}
else{
	echo "update failed";
}



?>