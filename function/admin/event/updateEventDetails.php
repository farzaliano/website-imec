<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_title'] !="" && $_POST['update_event_info'] !="") 
{
	// Inisialisasi
	$update_id = $_POST['update_id'];

	$title = $_POST['update_title'];

	$session = $_POST['update_session'];

	$event_info = $_POST['update_event_info'];

	$start_event = $_POST['update_start_event'];

	$end_event = $_POST['update_end_event'];

	$start_event2 = date ("Y-m-d H:i:s", strtotime($start_event));
	
	$end_event2 = date ("Y-m-d H:i:s", strtotime($end_event));

	if($start_event > $end_event)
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
	
	
	

	$event_user_update = $row['username'];
	$user_name = $row['full_name'];
	$event_user_update_date = date("Y-m-d");

	$query2 = "UPDATE event_calendar SET title = ?, session = ?, event_info = ?, start_event = ?, end_event = ?, user_update = ?, user_update_date = ? WHERE id = ?";
	
	
	$params = array("ssssssss" , $title, $session, $event_info, $start_event,$end_event,$event_user_update,$event_user_update_date,$update_id);
	$result = queryExecute($query2,$params);

		// $query2 = "UPDATE event_calendar SET title = ?, session = ?, event_info = ?, start_event = ?, end_event = ?, last_date_entry = ?, user_update = ?, user_update_date = ? WHERE id = ?";
// echo "$title, $session, $event_info, $start_event,$end_event,$last_date_entry,$event_user_update,$event_user_update_date,$update_id";

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Sertifikasi : Jadwal';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";
	}
	else{
		echo "update failed";
	}



	
}

else
{
	echo "ERROR_FIELD_NULL";
}

?>