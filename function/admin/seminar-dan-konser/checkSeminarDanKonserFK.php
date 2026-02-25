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
	$query = "SELECT form_seminar_id FROM form_seminar WHERE form_seminar_category_seminar = ?";
	$params = array("s" , $id);
	$result = queryReadAll($query,$params);
	 echo count($result);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request.!";
}

?>