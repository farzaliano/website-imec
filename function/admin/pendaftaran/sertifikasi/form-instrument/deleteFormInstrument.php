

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

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
	$id = $_POST['id'];
	$query = "DELETE FROM instrument_pendaftaran WHERE instrument_code = ?";
	mysqli_query($dbconn, $query);
	$params = array("s" , $id);
	$result = queryExecute($query,$params);
	if($result)
  		echo "success";
  	else
  		echo "failed to delete";
}

?>
