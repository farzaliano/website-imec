<?php 
session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
	$id = $_POST['id'];

	$queryCheck = "SELECT member_exam_report_file FROM member_exam_report WHERE member_id = ?";
	$paramsCheck = array("s" , $id);
	$resultCheck = queryReadAll($queryCheck,$paramsCheck);

	for ($i = 0; $i < count($resultCheck); $i++) 
	{
		unlink("../../files/membership_only_pages/" . $resultCheck[$i]['member_exam_report_file']);
	}

	$queryCheck2 = "SELECT member_appointment_file FROM member_appointment_detail WHERE member_id = ?";
	$paramsCheck2 = array("s" , $id);
	$resultCheck2 = queryReadAll($queryCheck2,$paramsCheck2);

	for ($i = 0; $i < count($resultCheck2); $i++) 
	{
		unlink("../../files/membership_only_pages/" . $resultCheck2[$i]['member_appointment_file']);
	}



	$query = "DELETE FROM member WHERE member_id = ?";
	$params = array("s" , $id);
	$result = queryExecute($query,$params);

	$query1 = "DELETE FROM member_exam_report WHERE member_id = ?";
	$params1 = array("s" , $id);
	$result1 = queryExecute($query1,$params1);

	$query2 = "DELETE FROM member_reward WHERE member_id = ?";
	$params2 = array("s" , $id);
	$result2 = queryExecute($query2,$params2);

	$query3 = "DELETE FROM member_voucher WHERE member_id = ?";
	$params3 = array("s" , $id);
	$result3 = queryExecute($query3,$params3);

	$query4 = "DELETE FROM member_schedule WHERE member_id = ?";
	$params4 = array("s" , $id);
	$result4 = queryExecute($query4,$params4);

	$query5 = "DELETE FROM member_appointment_detail WHERE member_id = ?";
	$params5 = array("s" , $id);
	$result5 = queryExecute($query5,$params5);

	if($result)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$id = $_SESSION['id'];
		$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);
		$user_name = $row['full_name'];
		$audit_trail_action = 'DELETE';
		$audit_trail_data_name = 'Kandidat Peserta';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";
	}
	else
	{
		echo "failed to delete";
	}
}

?>
