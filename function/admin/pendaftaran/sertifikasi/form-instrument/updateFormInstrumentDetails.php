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
$current_instrument_code = strtoupper($_POST['current_instrument_code']);

$instrument_code = strtoupper($_POST['update_instrument_code']);

$instrument_name = $_POST['update_instrument_name'];

$status = $_POST['status'];


// DUPLICATE RECORD VALIDATION
if($current_instrument_code != $instrument_code)
{
	$query2 = "SELECT instrument_code FROM instrument_pendaftaran WHERE instrument_code = ?";
	$params = array("s" , $instrument_code);
	$result = queryRead($query2,$params);

	if($result>0)
	{
		echo "ERROR_GRADE_EXIST";
		return false;
	}
}

$query2 = "UPDATE instrument_pendaftaran SET instrument_code = ?, instrument_name = ?, status = ? WHERE instrument_code = ?";
$params = array("ssss" , $instrument_code, $instrument_name, $status, $current_instrument_code);
$result = queryExecute($query2,$params);


if($result!=0)
{
	echo "success";
}
else{
	echo "update failed";
}



?>