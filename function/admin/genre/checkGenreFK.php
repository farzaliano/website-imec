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

	$query = "SELECT instrument_id FROM instrument WHERE genre_id = ?";
	$params = array("s" , $id);
	$result = queryReadAll($query,$params);

	$query2 = "SELECT item_id FROM item WHERE genre_id = ?";
	$params2 = array("s" , $id);
	$result2 = queryReadAll($query2,$params2);

	$query3 = "SELECT form_pelatihan_id FROM form_pelatihan WHERE genre = ?";
	$params3 = array("s" , $id);
	$result3 = queryReadAll($query3,$params3);

	$query4 = "SELECT syllabus_id FROM syllabus WHERE genre_id = ?";
	$params4 = array("s" , $id);
	$result4 = queryReadAll($query4,$params4);

	$query5 = "SELECT syllabus_diploma_id FROM syllabus_diploma WHERE genre_id = ?";
	$params5 = array("s" , $id);
	$result5 = queryReadAll($query5,$params5);

	echo count($result + $result2 + $result3 + $result4 + $result5);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>