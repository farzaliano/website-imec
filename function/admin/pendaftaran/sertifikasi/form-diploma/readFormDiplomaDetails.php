<?php 

session_start();
include('../../../../query.php');
include('../../../../dbc.php');


if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

$form_diploma_content_first = 222;
$form_diploma_content_last = 236;

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{
	$id = $_POST['id'];	
	
	$query1 = "SELECT *, round(candidate_price,0) as candidate_price_round, round(administration_fee,0) as administration_fee_round, round(candidate_price,0) + round(administration_fee,0) AS subtotal, preferred_date, candidate_permit from form_diploma WHERE form_diploma_id = ?";


	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}


	$result = array_merge($result1);

	// displaying JSON data
	echo json_encode($result);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>