<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	if(isset($_POST['get_status']))
	{
		// $_SESSION['isOwnProfile'] = 1; 

		$id = $_SESSION['id'];
		$query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);
		$username = $row['username'];
	}
	else
	{
		// $_SESSION['isOwnProfile'] = 0; 
		// Get user id
		$username = $_POST['id'];
	}
	

	// Get user details
	$query = "SELECT * from admin a join detail_admin d on a.username = d.username WHERE a.username = '$username'";

	$result = mysqli_query($dbconn, $query);
	$response = array();

	if(mysqli_num_rows($result) > 0) {
		while($row = mysqli_fetch_assoc($result))
		{
			$response = $row;
		}
	}
	else
	{
		$response['status'] = 200;
		$response['message'] = "Data not found.!";
	}

	// displaying JSON data
	echo json_encode($response);
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request.!";
}

?>