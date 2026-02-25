<?php 

session_start();
include('../../query.php');
include('../../dbc.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if(isset($_POST['id']) && isset($_POST['id']) != "")
{
	$id = $_POST['id'];

	$query = "SELECT phpmailer_id, email, receive_email from phpmailer WHERE phpmailer_id = ?";
	$params = array("s" , $id);
	if($row = queryRead($query,$params)) {
		$response = $row;
	}
	else
	{
		$response['status'] = 200;
		$response['message'] = "Data not found!";
	}
	echo json_encode($response);
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>