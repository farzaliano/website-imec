<?php 
session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST['id'])) 
{
	$query = "DELETE FROM audit_trail";
	$result = mysqli_query($dbconn, $query);
	if($result)
	{
		$query2 = "ALTER TABLE audit_trail AUTO_INCREMENT = 1";
		$result2 = mysqli_query($dbconn, $query2);
		if($result2)
		{
			echo "success";
		}
	}
	else
	{
		echo $result;
	}
}

?>