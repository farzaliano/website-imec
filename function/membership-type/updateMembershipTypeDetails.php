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
$membership_id = $_POST['update_membershipType_id'];

$membership_name = $_POST['update_membershipType_name'];

$membership_fee = $_POST['update_membershipType_fee'];

$membership_info = $_POST['update_membershipType_info'];

$membership_status = $_POST['update_membershipType_status'];

$side_menu_id = $_POST['side_menu_id'];


//set variabel values.
$id = $_SESSION['id'];
//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);

$user_update = $row['username'];
$user_update_date = date("Y-m-d");
$user_name = $row['full_name'];

$query2 = "UPDATE membership SET status = ?, membership_name = ?, membership_fee = ?, membership_info = ?, user_update = ?, user_update_date = ? WHERE membership_id = ?";

$params = array("sssssss" , $membership_status, $membership_name, $membership_fee, $membership_info ,$user_update, $user_update_date, $membership_id);
$result = queryExecute($query2,$params);

$query2 = "UPDATE side_menu SET side_menu_name = ?, user_update = ?, user_update_date = ? WHERE side_menu_id = ?";

$params = array("ssss" , $membership_name, $user_update, $user_update_date, $side_menu_id);
$result = queryExecute($query2,$params);

if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Tipe Membership';
	$audit_trail_status = '1';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name,  $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);
	echo "success";
}
else{
	echo "update failed";
}





?>