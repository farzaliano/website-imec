<?php 

session_start();
include('../../../query.php');
include('../../../dbc.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{
	$id = $_POST['id'];	

	$query = "SELECT * from form_seminar f JOIN seminar_dan_konser s ON(f.form_seminar_category_seminar = s.seminar_dan_konser_id) JOIN side_menu m ON(f.form_seminar_category = m.side_menu_id) WHERE form_seminar_id = ?";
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