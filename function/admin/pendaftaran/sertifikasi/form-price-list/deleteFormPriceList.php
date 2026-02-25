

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
	$query = "DELETE FROM price WHERE price_id = ?";
	mysqli_query($dbconn, $query);
	$params = array("s" , $id);
	$result = queryExecute($query,$params);

	if($result)
  		echo "DELETE FROM price WHERE price_id = $id";
  	else
  		echo "failed to delete";
  
}

?>