<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


if ($_POST['update_belanjaOnlineCategory_name'] !="") 
{

	// Inisialisasi
	$belanjaOnlineCategory_id = $_POST['update_belanjaOnlineCategory_id'];

	$belanjaOnlineCategory_name = $_POST['update_belanjaOnlineCategory_name'];

	$belanjaOnlineCategory_status = $_POST['update_belanjaOnlineCategory_status'];


	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");


	$query = "UPDATE category_belanja_online SET category_belanja_online_name = ?, status = ?, user_update = ?, user_update_date = ? WHERE category_belanja_online_id = ?";
	$params = array("sssss" , $belanjaOnlineCategory_name,$belanjaOnlineCategory_status, $user_update, $user_update_date, $belanjaOnlineCategory_id);

	$result = queryExecute($query,$params);

	$successStatus = true;

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Belanja Online : Kategori';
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