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

	$query1 = "SELECT * from cart WHERE cart_id = ?";
	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}
	$query2 = "SELECT * FROM cart_detail WHERE cart_id = ?";
	$params2 = array("s" , $id);
	if($row2 = queryReadAll($query2,$params2)) {
		$result2 = $row2;
	}
	$items = count($result2);
	$item_count = array('item_count'=>$items);

	$result = array_merge($result1,$result2,$item_count);
	// displaying JSON data
	echo json_encode($result);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>