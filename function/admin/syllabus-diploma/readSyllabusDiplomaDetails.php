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
	$response1 = [];
	$response2 = [];
	
	$title_1 = "PERFORMANCE DIPLOMA";
	$title_2 = "TEACHING DIPLOMA";
	$title_3 = "THEORY AND COMPOSITITION DIPLOMA";
	

	$query = "SELECT s.exam_id, exam_name, genre_name, instrument_name, syllabus_diploma_title, syllabus_diploma_subtitle, syllabus_image, grade_exam_image, s.genre_id, s.instrument_id, s.user_create, s.user_update, s.user_update_date, s.user_create_date from syllabus_diploma s  LEFT JOIN exam e on(s.exam_id = e.exam_id) LEFT JOIN instrument i on(s.instrument_id = i.instrument_id) LEFT JOIN genre g on(g.genre_id = s.genre_id) WHERE syllabus_diploma_id = ?";
	$params = array("s" , $id);
	if($row = queryReadAll($query,$params)) {
		$response1 = $row;
	}
	$query2 = "SELECT syllabus_diploma_id,detail_title,detail_paragraph,button,button_digital,button_title,button_title_digital,button_color,button_color_digital,font_button_color,font_button_color_digital,file_id,file_id_digital, (SELECT file_name FROM file WHERE file_id = s.file_id) as file_name, (SELECT file_name FROM file WHERE file_id = file_id_digital) as file_name_digital FROM syllabus_diploma_detail s WHERE syllabus_diploma_id = ? ORDER BY detail_title= ?, detail_title= ?, detail_title= ?"; 
	$params2 = array("ssss" , $id, $title_3, $title_2, $title_1);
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