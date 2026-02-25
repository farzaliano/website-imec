<?php 

session_start();
require '../../../dbc.php';
require '../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['layanan_tambahan_name'] !="" && $_POST['layanan_tambahan_info'] != "" && $_POST['layanan_tambahan_button_name'] != "")
// {
	// Inisialisasi
	$nama_layanan = $_POST['layananTambahan_name'];

	$harga_layanan = $_POST['layananTambahan_price'];

	$info_layanan = $_POST['layananTambahan_info'];

	$status = $_POST['layananTambahan_status'];

	// if($layanan_tambahan_active_date > $layanan_tambahan_expire_date)
	// {
	// 	echo "ERROR_EXPIRE_DATE";
	// 	return false; 
	// }


	//set variabel values.
$id = $_SESSION['id'];

	//GET username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);

$user_create = $row['username'];
$user_update = $row['username'];
$user_name = $row['full_name'];
$user_create_date = date("Y-m-d");
$user_update_date = date("Y-m-d");


//get last position
$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM layanan_tambahan");
$row = mysqli_fetch_array($result);
$position = $row['lastPos'] + 1;


$query = "INSERT INTO layanan_tambahan (nama_layanan, harga_layanan, info_layanan, position, user_create, user_create_date, user_update, user_update_date, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?);";
$params = array("sssssssss" , $nama_layanan, $harga_layanan, $info_layanan, $position, $user_create,$user_create_date,$user_update,$user_update_date, $status);
$result = queryExecute($query,$params);


if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Program Pelatihan';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
	echo "success";
}
// }
// else
// {
// 	echo "ERROR_FIELD_NULL";
// }
?>