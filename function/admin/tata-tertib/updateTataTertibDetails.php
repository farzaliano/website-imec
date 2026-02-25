<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['tata_tertib_title'] !="" && $_POST['tata_tertib_info'] !="" ) 
{
	// Inisialisasi
	$tata_tertib_id = $_POST['tata_tertib_id'];

	$tata_tertib_title = $_POST['tata_tertib_title'];

	$tata_tertib_info = $_POST['tata_tertib_info'];

	$tata_tertib_file = $_POST['tata_tertib_file'];


	if($tata_tertib_file == '')
	{
		$tata_tertib_file = null;
	}
	// $status = $_POST['status'];

	// $active_date = $_POST['active_date'];

	// $expire_date = $_POST['expire_date'];


	// if($active_date > $expire_date)
	// {
	// 	echo "ERROR_EXPIRE_DATE";
	// 	return false; 
	// }


	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");


	$query = "UPDATE tata_tertib SET tata_tertib_title = ?, tata_tertib_info = ?, file_id = ?, user_update = ?, user_update_date = ? WHERE tata_tertib_id = ?";
	$params = array("ssssss" , $tata_tertib_title, $tata_tertib_info, $tata_tertib_file, $user_update, $user_update_date, $tata_tertib_id);
	$result = queryExecute($query,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Sertifikasi : Tata Tertib';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";
	}
	else
	{
		echo "update failed";
	}
}


else
{
	echo "ERROR_FIELD_NULL";
}

?>