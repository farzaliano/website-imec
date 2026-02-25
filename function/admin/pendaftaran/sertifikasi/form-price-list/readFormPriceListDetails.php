<?php 

session_start();
include('../../../../query.php');
include('../../../../dbc.php');


if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	// Get user id
	$id = $_POST['id'];

	// Get user details
	$query = "SELECT price_id, price_value, round(price_value,0) as price_value_round, status from price WHERE price_id = '$id'";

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