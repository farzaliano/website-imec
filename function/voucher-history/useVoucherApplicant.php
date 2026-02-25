<?php 
session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
	$id = $_POST['id'];
	// $query = "DELETE FROM genre WHERE genre_id = ?";
	$query = "UPDATE applicant_voucher SET status = '0' WHERE applicant_voucher_id = ?";
	mysqli_query($dbconn, $query);
	$params = array("s" , $id);
	$result = queryExecute($query,$params);
	if($result)
  		echo "success";
  	else
  		echo "failed to delete";
}

?>
