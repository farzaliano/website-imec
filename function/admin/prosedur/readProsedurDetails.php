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
	$result1 = [];
	$result2 = [];
	
	$query1 = "SELECT *, p.user_create, p.user_update, p.user_create_date, p.user_update_date from prosedur p LEFT JOIN file f ON(p.file_id = f.file_id) WHERE prosedur_id = ?";
	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}
	$query2 = "SELECT * FROM prosedur_list_button WHERE prosedur_id = ?";
	$params2 = array("s" , $id);
	if($row2 = queryReadAll($query2,$params2)) {
		$result2 = $row2;
	}

	$buttons = count($result2);
	$button_count = array('button_count'=>$buttons);

	$result = array_merge($result1,$result2,$button_count);

	// displaying JSON data
	echo json_encode($result);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>