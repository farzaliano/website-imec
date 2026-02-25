<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_tipeUpload_name'] !="" ) 
{


	// $tipe_upload_genre = null;
	// $tipe_upload_instrument = null;

	// Inisialisasi
	$update_tipe_upload_id = $_POST['update_tipe_upload_id'];

	$update_tipeUpload_name = $_POST['update_tipeUpload_name'];


	

	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");

	$query = "UPDATE tipe_upload SET tipe_upload_name = ?, user_update = ?, user_update_date = ? WHERE tipe_upload_id = ?";
	$params = array("ssss" , $update_tipeUpload_name,$user_update, $user_update_date, $update_tipe_upload_id);

	$result = queryExecute($query,$params);

	$successStatus = true;

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Tipe File Upload Pengunjung';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
			
		echo("success");

	}
	/* UPDATE EXCECUTE FAILED */
	else
	{
		echo "update failed";
		return false;
	}


}


else
{
	echo "ERROR_FIELD_NULL";
}

?>