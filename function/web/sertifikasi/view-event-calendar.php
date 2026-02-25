<?php 

session_start();
include('../../query.php');
include('../../dbc.php');

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	// Get user id
	$id = mysqli_escape_string($dbconn, $_POST['id']);

	// Get user details
	$query = "SELECT title, event_info,
			  DATE_FORMAT(DATE(start_event), '%M %Y, %D') as start_event_date, session, TIME(start_event) as start_event_time,
			  DATE_FORMAT(DATE(end_event), '%M %Y, %D') as end_event_date, TIME(end_event) as end_event_time
			  FROM event_calendar WHERE id = ?";

	$params = array("s" , $id);

	$result = queryReadAll_load_event($query,$params);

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