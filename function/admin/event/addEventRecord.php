<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['title'] !="" && $_POST['event_info'] !="") 
{
	// Inisialisasi
	$title = $_POST['title'];

	$session = $_POST['session'];

	$event_info = $_POST['event_info'];

	$start_event = $_POST['start_event'];

	$end_event = $_POST['end_event'];

	$start_event2 = date ("Y-m-d H:i:s", strtotime($start_event));
	
	$end_event2 = date ("Y-m-d H:i:s", strtotime($end_event));

	if($start_event > $end_event)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}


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
	$event_user_create_date = date("Y-m-d");
	$event_user_update_date = date("Y-m-d");


	// $query = "INSERT INTO event (title, session, event_info, start_event, end_event, last_date_entry, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?,  ?, ?, ?,?);";
	// $params = array("sssddsssss" , $title, $session, $event_info, $start_event,$end_event,$last_date_entry,$user_create,$event_user_create_date,$user_update,$event_user_update_date);
	// $result = queryExecute($query,$params);
	$query = "INSERT INTO event_calendar (title, session, event_info, start_event, end_event, user_create, user_create_date, user_update, user_update_date) VALUES ('$title', '$session', '$event_info', '$start_event2','$end_event2','$user_create','$event_user_create_date','$user_update','$event_user_update_date');";

// echo "$title, $session, $event_info, $start_event2,$end_event2,$last_date_entry,$user_create,$event_user_create_date,$user_update,$event_user_update_date";
	// mysqli_query($dbconn, $query);

	// if($result!=0)
	if(mysqli_query($dbconn, $query))
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Sertifikasi : Jadwal';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";
	}
	// else{
	// 	echo "errorrrr";
	// }
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>