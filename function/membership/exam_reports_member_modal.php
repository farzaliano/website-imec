<?php 
	session_start();
	require '../dbc.php';
	require '../query.php';


	if (isset($_SESSION['idm']) && isset($_POST['id'])) {

		$id = $_SESSION['idm'];	
		$exam_report_id = $_POST['id'];

		$query_data_result = "SELECT member_exam_report_info FROM member_exam_report WHERE member_exam_report_id = ?";

		$params = array("i" , $exam_report_id);

		$data_result = queryReadAll($query_data_result,$params);

		echo $data_result[0]['member_exam_report_info'];
	}
?>
