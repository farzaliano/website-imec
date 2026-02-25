<?php 

session_start();
include('../../query.php');
include('../../dbc.php');


if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	// Get user id
	$id = $_POST['id'];

	// Get user details
	$query = "SELECT * from biaya b left join file f on(b.file_id = f.file_id) WHERE biaya_id = ?";
	$params = array("s" , $id);
	if($row = queryRead($query,$params)) {
		$response = $row;
	}
	else
	{
		$response['status'] = 200;
		$response['message'] = "Data not found!";
	}

	// displaying JSON data
	echo json_encode($response);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>