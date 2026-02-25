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

	$query = "SELECT *, c.status, c.active_date, c.expire_date, c.user_create, c.user_update, c.user_create_date, c.user_update_date from dynamic_content_navigasi c LEFT JOIN navigasi_menu f ON(c.id = f.navigasi_menu_id) WHERE dynamic_content_id = ?";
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