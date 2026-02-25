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

	$query1 = "SELECT * from program_pelatihan WHERE program_pelatihan_id = ?";
	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}

	$query2 = "SELECT * FROM program_pelatihan_list_button WHERE program_pelatihan_id = ?";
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