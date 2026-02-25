<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

	// Inisialisasi
$member_id = $_POST['update_member_id'];

// $member_category = $_POST['update_member_category'];

$member_name = $_POST['update_member_name'];

$member_phone = $_POST['update_member_phone'];

$member_address = $_POST['update_member_address'];

// $member_email = $_POST['update_member_email'];

$member_membership = $_POST['update_member_membership'];
if(!$member_membership)
{
	$member_membership = null;
}

$member_status = $_POST['update_member_status'];
if(!$applicant_status)
{
	$applicant_status = null;
}

$member_active_date = $_POST['update_member_active_date'];
if(!$member_active_date)
{
	$member_active_date = null;
}

$member_expire_date = $_POST['update_member_expire_date'];
if(!$member_expire_date)
{
	$member_expire_date = null;
}



	//set variabel values.
$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

$params = array("i" , $id);
$row = queryRead($query,$params);


$member_user_update = $row['username'];
	$user_name = $row['full_name'];
$member_user_update_date = date("Y-m-d");

$query2 = "UPDATE member SET nama = ?, telepon = ?, alamat = ?, member_membership = ?, active_date = ?, expire_date = ?, member_status = ? WHERE member_id = ?";


$params = array("ssssssss" , $member_name, $member_phone, $member_address, $member_membership, $member_active_date, $member_expire_date, $member_status, $member_id);
$result = queryExecute($query2,$params);



if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Kandidat Peserta';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
	echo "success";

}
else{
	echo "update failed";
}

?>