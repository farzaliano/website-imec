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

	$query = "SELECT grade_and_price_id, kategori, kode_form, grade, price, price_digital, round(price,0) as price_value_round, round(price_digital,0) as price_digital_value_round from grade_and_price WHERE grade_and_price_id = ?";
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