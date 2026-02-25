<?php 

session_start();
include('../../../../query.php');
include('../../../../dbc.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{
	$id = $_POST['id'];

	$query = "SELECT member_fee_id, member_fee_price, round(member_fee_price,0) as price_value_round from member_fee WHERE member_fee_id = ?";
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