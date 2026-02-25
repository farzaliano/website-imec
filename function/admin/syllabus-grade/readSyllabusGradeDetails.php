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

	$id = $_POST['id'];
	$query = "SELECT *, (SELECT file_name from file where file_id = file_id_digital) as file_name_digital, s.user_create, s.user_update, s.user_update_date, s.user_create_date from syllabus s LEFT JOIN genre g on(s.genre_id=g.genre_id) LEFT JOIN instrument i on(s.instrument_id=i.instrument_id) LEFT JOIN exam e on(s.exam_id = e.exam_id) LEFT JOIN file f ON(s.file_id = f.file_id)  WHERE syllabus_id = ?";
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