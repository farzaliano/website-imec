<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['member_exam_schedule_file'] !="" && $_POST['member_exam_schedule_applicant'] != "")  
{
	// Inisialisasi
	$member_exam_schedule_date = $_POST['member_exam_schedule_date'];

	$member_exam_schedule_file = $_POST['member_exam_schedule_file'];
    
    $member_exam_schedule_applicant = $_POST['member_exam_schedule_applicant'];
	


	//set variabel values.
		$id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);

		$user_create = $row['username'];
		$user_update = $row['username'];
	$user_name = $row['full_name'];
		$user_create_date = date("Y-m-d");
		$user_update_date = date("Y-m-d");




		$query = "INSERT INTO member_exam_schedule (applicant_id, member_exam_schedule_date, file_id, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?);";
		$params = array("sssssss" , $member_exam_schedule_applicant, $member_exam_schedule_date, $member_exam_schedule_file, $user_create,$user_create_date,$user_update,$user_update_date);
		$result = queryExecute($query,$params);


	// mysqli_query($dbconn, $query);

		if($result!=0)
		{
			/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Exam Timetable';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
			echo "success";
		}
	}
	else
	{
		echo "ERROR_FIELD_NULL";
	}
	?>