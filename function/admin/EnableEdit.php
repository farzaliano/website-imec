<?php  

session_start();
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{
	$master_key = "root";

	// Get user id
	$id = $_POST['id'];

	//set variabel values.
	$id_login = mysqli_real_escape_string($dbconn, $_SESSION['id']);

	//ambil username berdasarkan id
	$query1 = "SELECT a.username, level_admin FROM admin a join detail_admin d on a.username = d.username WHERE id = $id_login";
	$result = mysqli_query($dbconn, $query1);

	$row = mysqli_fetch_assoc($result);

	$username = $row['username'];
	$level_admin = $row['level_admin'];
	
	if ($level_admin == 0 && $username == $master_key) {

		echo "enable_all";
	}
	else if($id == $username)
	{
		echo "enable";
	}

	else
	{
		echo "disable";
	}
}

?>