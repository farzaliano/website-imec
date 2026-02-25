<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_SESSION["id"]) 
{
	$id = $_SESSION['id'];
	$query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
	$username = $row['username'];
	
	$query = "UPDATE admin SET last_active_time = NOW() WHERE username = ?";
	$params = array("s" , $username);
	$result = queryExecute($query,$params);

	if($result!=0)
	{
		echo("success");
	}
	else
	{
		echo("update failed");
	}
}

?>