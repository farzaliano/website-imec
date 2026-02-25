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

	// Get user id
	$id = $_POST['id'];

	// Get user details
	$query = "SELECT biaya_id FROM biaya WHERE file_id = ?";
	$params = array("s" , $id);
	$result = queryReadAll($query,$params);

	$query2 = "SELECT prosedur_id FROM prosedur WHERE file_id = ?";
	$params2 = array("s" , $id);
	$result2 = queryReadAll($query2,$params2);

	$query3 = "SELECT tata_tertib_id FROM tata_tertib WHERE file_id = ?";
	$params3 = array("s" , $id);
	$result3 = queryReadAll($query3,$params3);

	$query4 = "SELECT syllabus_id FROM syllabus WHERE file_id = ?";
	$params4 = array("s" , $id);
	$result4 = queryReadAll($query4,$params4);

	$query5 = "SELECT syllabus_diploma_id FROM syllabus_diploma_detail WHERE file_id = ?";
	$params5 = array("s" , $id);
	$result5 = queryReadAll($query5,$params5);

	$query6 = "SELECT id FROM teori_musik WHERE file_id = ?";
	$params6 = array("s" , $id);
	$result6 = queryReadAll($query6,$params6);

	$query7 = "SELECT member_exam_result_id FROM member_exam_result WHERE file_id = ?";
	$params7 = array("s" , $id);
	$result7 = queryReadAll($query7,$params7);

	$query8 = "SELECT member_exam_schedule_id FROM member_exam_schedule WHERE file_id = ?";
	$params8 = array("s" , $id);
	$result8 = queryReadAll($query8,$params8);

	echo count($result + $result2 + $result3 + $result4 + $result5 + $result6 + $result7 + $result8);
	// echo count($result4);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request.!";
}

?>