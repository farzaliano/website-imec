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

	$query = "SELECT s.exam_id, exam_name, genre_name, instrument_name, syllabus_diploma_title, syllabus_diploma_subtitle, syllabus_image, grade_exam_image, s.genre_id, s.instrument_id, s.user_create, s.user_update, s.user_update_date, s.user_create_date from syllabus_diploma s  LEFT JOIN exam e on(s.exam_id = e.exam_id) LEFT JOIN instrument i on(s.instrument_id = i.instrument_id) LEFT JOIN genre g on(g.genre_id = s.genre_id) WHERE syllabus_diploma_id = ?";
	$params = array("s" , $id);
	if($row = queryReadAll($query,$params)) {
		$response1 = $row;
	}
	$query2 = "SELECT * FROM syllabus_diploma_detail a left join file f on(a.file_id = f.file_id) WHERE syllabus_diploma_id = ?"; 
	$params2 = array("s" , $id);
	if($row2 = queryReadAll($query2,$params2)) {
		$response2 = $row2;
	}

	$result = array_merge($response1,$response2);

	// displaying JSON data

	echo json_encode($result);



	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request.!";
}

?>