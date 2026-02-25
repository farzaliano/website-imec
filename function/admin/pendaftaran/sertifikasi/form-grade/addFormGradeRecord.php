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
$grade_code = strtoupper($_POST['grade_code']);

$grade_name = strtoupper($_POST['grade_name']);


$query2 = "SELECT grade_code FROM grade_pendaftaran WHERE grade_code = ?";
$params = array("s" , $grade_code);
$result = queryRead($query2,$params);

if($result>0)
{
	echo "ERROR_GRADE_EXIST";
	return false;
}



$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM grade_pendaftaran");
$row = mysqli_fetch_array($result);
$position = $row['lastPos'] + 1;


$query = "INSERT INTO grade_pendaftaran (grade_code, grade_name) VALUES (?, ?);";
$params = array("ss" , $grade_code, $grade_name);
$result = queryExecute($query,$params);

if($result!=0)
{
	echo "success";
}

?>