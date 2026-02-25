<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}



if ($_POST['update_exam_schedule_name'] !="") 
{
	$exam_schedule_id = $_POST['update_exam_schedule_id'];

	$exam_schedule_name = $_POST['update_exam_schedule_name'];

	$exam_schedule_start_date = date ("Y-m-d H:i:s", strtotime($_POST['update_exam_schedule_start_date']));

	$exam_schedule_end_date = date ("Y-m-d H:i:s", strtotime($_POST['update_exam_schedule_end_date']));

	if($exam_schedule_start_date > $exam_schedule_end_date)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}






	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");


	$query = "UPDATE exam_schedule SET exam_schedule_name = ?,  exam_schedule_start_date = ?, exam_schedule_end_date = ?, user_update = ?, user_update_date = ? WHERE exam_schedule_id = ?";
	$params = array("ssssss" , $exam_schedule_name, $exam_schedule_start_date, $exam_schedule_end_date, $user_update, $user_update_date, $exam_schedule_id);

	$result = queryExecute($query,$params);

	$successStatus = true;

	if($result!=0)
	{


				$successStatus = true;

			
		
	}
	/* UPDATE EXCECUTE FAILED */
	else
	{
		echo "update failed";
		return false;
	}

if($successStatus)
{
	/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Daftar Individual Timetable';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
	echo("success");
}
	}



else
{
	echo "ERROR_FIELD_NULL";
}

?>