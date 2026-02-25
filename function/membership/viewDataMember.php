<?php 

session_start();
include('../query.php');
include('../dbc.php');


// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	// Get user id
	$id = $_POST['id'];

	// Get user details
	$query_data_count = "SELECT nama, email, telepon FROM member WHERE member_id = ?";

	$params = array("s" , $id);

	$result = queryReadAll_load_event($query_data_count,$params);
	
	$response = array();

	if(count($result) > 0) {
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