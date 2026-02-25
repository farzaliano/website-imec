<?php 

session_start();
include('../query.php');
include('../dbc.php');


if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	// Get user id
	$id = $_POST['id'];

	// Get user details
	$query = "SELECT member_id FROM member WHERE member_membership = ?";
	$params = array("s" , $id);
	$result = queryReadAll($query,$params);

	$query2 = "SELECT applicant_id FROM applicant WHERE applicant_membership = ?";
	$params2 = array("s" , $id);
	$result2 = queryReadAll($query2,$params2);

	echo count($result + $result2);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request.!";
}

?>