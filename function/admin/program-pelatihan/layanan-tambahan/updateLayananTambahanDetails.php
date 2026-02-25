<?php 

session_start();
require '../../../dbc.php';
require '../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['update_nama_layanan'] !="" && $_POST['update_info_layanan'] != "" && $_POST['update_harga_layanan'] != "") 
// {
	// Inisialisasi
	$layanan_id = $_POST['layananTambahan_id'];

	$nama_layanan = $_POST['layananTambahan_name'];

	$harga_layanan = $_POST['layananTambahan_price'];

	$info_layanan = $_POST['layananTambahan_info'];
	$status = $_POST['layananTambahan_status'];


	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");

	$query2 = "UPDATE layanan_tambahan SET nama_layanan = ?, harga_layanan = ?, info_layanan = ?, user_update = ?, user_update_date = ?, status = ? WHERE layanan_id = ?";
	
	
	$params = array("sssssss" , $nama_layanan, $harga_layanan, $info_layanan, $user_update, $user_update_date, $status, $layanan_id);
	$result = queryExecute($query2,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Program Pelatihan';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";
	}
	else{
		echo "update failed";
	}



	
// }

// else
// {
// 	echo "ERROR_FIELD_NULL";
// }

?>