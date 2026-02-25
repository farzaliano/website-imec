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

	$query = "SELECT *, b.genre_id, b.instrument_id, b.status, b.position, b.user_create, b.user_create_date, b.user_update, b.user_update_date, instrument_belanja_online_name, category_belanja_online_name FROM item b LEFT JOIN genre g ON(b.genre_id = g.genre_id) LEFT JOIN instrument i ON (b.instrument_id = i.instrument_id) LEFT JOIN side_menu s ON(b.item_category = s.side_menu_id) LEFT JOIN instrument_belanja_online o ON(b.instrument_belanja_online_id = o.instrument_belanja_online_id) LEFT JOIN category_belanja_online c ON(b.category_belanja_online_id = c.category_belanja_online_id) WHERE item_id = ?";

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