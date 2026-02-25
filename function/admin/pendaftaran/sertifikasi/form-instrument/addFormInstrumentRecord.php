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
$instrument_code = strtoupper($_POST['instrument_code']);

$instrument_name = $_POST['instrument_name'];

$status = $_POST['status'];


$query2 = "SELECT instrument_code FROM instrument_pendaftaran WHERE instrument_code = ?";
$params = array("s" , $instrument_code);
$result = queryRead($query2,$params);

if($result>0)
{
	echo "ERROR_GRADE_EXIST";
	return false;
}



$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM instrument_pendaftaran");
$row = mysqli_fetch_array($result);
$position = $row['lastPos'] + 1;


$query = "INSERT INTO instrument_pendaftaran (instrument_code, instrument_name, status, position) VALUES (?, ?, ?, ?);";
$params = array("ssss" , $instrument_code, $instrument_name, $status, $position);
$result = queryExecute($query,$params);

if($result!=0)
{
	echo "success";
}

?>