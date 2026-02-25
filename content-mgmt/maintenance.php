<?php 

session_start();
require '../function/dbc.php';
require '../function/query.php';

if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../admin/login.php");
	exit;
}
	// Inisialisasi
	$maintenance = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['id']))));
    
		$query1 = "UPDATE maintenance SET status = ?";

		//create array for prepared statement's param
		$params = array("s" ,$maintenance);

		//call prepared statement function
		$result = queryExecute($query1,$params);

        echo $result;
?>