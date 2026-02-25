<?php 

session_start();
include('../../../../query.php');
include('../../../../dbc.php');


if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

$form_duetchoral_content_first = 205;
$form_duetchoral_content_last = 219;
$form_category = 'form_duetchoral';

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	$id = $_POST['id'];	
	$result1 = [];
	$result3 = [];
	$result4 = [];

	$query1 = "SELECT * from form_duetchoral WHERE form_duetchoral_id = ?";
	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}

	$query3 = "SELECT form_duetchoral_candidate_id, form_duetchoral_id, candidate_first_name, candidate_middle_name, candidate_last_name, candidate_birthdate, candidate_gender, candidate_email, candidate_subject, candidate_permit FROM form_duetchoral_candidate WHERE form_duetchoral_id = ?";
	$params3 = array("s" , $id);
	if($row3 = queryReadAll($query3,$params3)) {
		$result3 = $row3;
	}

	$result4 = query("SELECT content_name FROM content WHERE category = 'form_duetchoral'");
	$candidates = count($result3);
	
	$candidate_count = array('candidate_count'=>$candidates);
	$subtotal = array('subtotal'=>0);

	$result = array_merge($result1,$result3,$result4,$subtotal,$candidate_count);

	// displaying JSON data
	echo json_encode($result);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>