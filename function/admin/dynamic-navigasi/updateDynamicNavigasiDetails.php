<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_dynamic_navigasi_content'] !="" && $_POST['update_dynamic_navigasi_title'] !="" && $_POST['update_dynamic_navigasi_page'] !="" ) 
{



	// Inisialisasi
	$update_dynamic_navigasi_id = $_POST['update_dynamic_navigasi_id'];

	$update_dynamic_navigasi_title = $_POST['update_dynamic_navigasi_title'];

	$update_dynamic_navigasi_page = $_POST['update_dynamic_navigasi_page'];

	$update_dynamic_navigasi_content = $_POST['update_dynamic_navigasi_content'];

	$update_active_date = $_POST['update_dynamic_navigasi_active_date'];

	$update_expire_date = $_POST['update_dynamic_navigasi_expire_date'];

	$update_status = $_POST['update_dynamic_navigasi_status'];


	if($update_active_date > $update_expire_date)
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

	$query = "UPDATE dynamic_content_navigasi SET id = ?,  dynamic_content_title = ?, dynamic_content_content = ?, status = ?, active_date = ?, expire_date = ?, user_update = ?, user_update_date = ? WHERE dynamic_content_id = ?";
	$params = array("sssssssss" , $update_dynamic_navigasi_page, $update_dynamic_navigasi_title, $update_dynamic_navigasi_content, $update_status, $update_active_date, $update_expire_date, $user_update, $user_update_date, $update_dynamic_navigasi_id);

	$result = queryExecute($query,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Konten Dinamis Navigasi';
		$audit_trail_status = '1';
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