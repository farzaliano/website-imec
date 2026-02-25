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
	$exam_id = $_POST['exam_id'];

	// Get user details
	$query = "SELECT * from teori_musik_grade_map_detail d LEFT JOIN teori_musik_grade_map t ON(d.teori_musik_grade_map_id = t.teori_musik_id) LEFT JOIN exam e ON(d.exam_id = e.exam_id) WHERE d.teori_musik_grade_map_id = ? AND d.exam_id = ?";
	$params = array("ss" , $id, $exam_id);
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