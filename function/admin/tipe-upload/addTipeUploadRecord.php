<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


if ($_POST['tipeUpload_name'] !="") 
{

	// $tipe_upload_genre = null;
	// $tipe_upload_instrument = null;

	// Inisialisasi
	$tipeUpload_name = $_POST['tipeUpload_name'];

	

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

	// get last position
	$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM tipe_upload");
	$row = mysqli_fetch_array($result);
	$position = $row['lastPos'] + 1;

	$query = "INSERT INTO tipe_upload(tipe_upload_name, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?);";
	
	$params = array("ssssss", $tipeUpload_name, $position, $user_create, $user_create_date, $user_update, $user_update_date);
	
	if(queryExecute($query,$params)){

/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Tipe File Upload Pengunjung';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
				echo "success";
			

	}
	else
	{
		echo "error 1";
		// exit();
	}

	// echo "success";
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>