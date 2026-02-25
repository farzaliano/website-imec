<?php 

session_start();
include('../../../../query.php');
include('../../../../dbc.php');


if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

$form_certificate_content_first = 205;
$form_certificate_content_last = 219;
$form_category = 'form_certificate';

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	$id = $_POST['id'];
	$result1 = [];
	$result3 = [];
	$result4 = [];
	$result5 = [];
	
	$query1 = "SELECT * from form_certificate WHERE form_certificate_id = ?";
	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}

	$query3 = "SELECT form_certificate_candidate_id, form_certificate_id, candidate_first_name, candidate_middle_name, candidate_last_name, candidate_birthdate, candidate_gender, candidate_email, candidate_subject, candidate_grade, candidate_level, round(candidate_price,0) as price_value_round, candidate_permit FROM form_certificate_candidate WHERE form_certificate_id = ?";
	$params3 = array("s" , $id);
	if($row3 = queryReadAll($query3,$params3)) {
		$result3 = $row3;
	}

	$result4 = query("SELECT content_name FROM content WHERE category = 'form_certificate'");


	$candidates = count($result3);

	$query5 = "SELECT (sum(round(candidate_price,0)) + ($candidates * round(administration_fee,0))) AS subtotal FROM form_certificate_candidate c JOIN form_certificate f ON(c.form_certificate_id = f.form_certificate_id) WHERE c.form_certificate_id = ?";
	$params5 = array("s" , $id);
	if($row5 = queryReadAll($query5,$params5)) {
		$result5 = $row5;
	}
	
	$candidate_count = array('candidate_count'=>$candidates);
	$subtotal = array('subtotal'=>$result5[0]['subtotal']);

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