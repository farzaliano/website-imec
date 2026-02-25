<?php 
session_start();
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{

	$id = $_POST['id'];
	
// 	$query_detail = "DELETE FROM detail_admin WHERE username = '$id'";
// 	mysqli_query($dbconn, $query_detail);

// 	$query_master = "DELETE FROM admin WHERE username = '$id'";
// 	mysqli_query($dbconn, $query_master);
	
	$query1 = "UPDATE admin SET status_id = '-2' WHERE username = '$id'";
    mysqli_query($dbconn, $query1);

  
  	echo "success";
  
}

?>