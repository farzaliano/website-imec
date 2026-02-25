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

	$query = "SELECT level_theory, file_name, s.id_level, s.file_id, syllabus_image, teori_img, s.user_create, s.user_update, s.user_update_date, s.user_create_date from teori_musik s LEFT JOIN level_pathway g on(s.id_level=g.level_id) LEFT JOIN file f ON(s.file_id = f.file_id) WHERE id = ?";
	$params = array("s" , $id);
	if($row = queryRead($query,$params)) {
		$response = $row;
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