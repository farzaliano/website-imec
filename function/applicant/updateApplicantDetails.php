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
$applicant_id = $_POST['update_applicant_id'];

$applicant_category = $_POST['update_applicant_category'];
if(!$applicant_category)
{
	$applicant_category = null;
}

$applicant_name = $_POST['update_applicant_name'];

$applicant_phone = $_POST['update_applicant_phone'];

$applicant_address = $_POST['update_applicant_address'];

// $applicant_email = $_POST['update_applicant_email'];

$applicant_membership = $_POST['update_applicant_membership'];
if(!$applicant_membership)
{
	$applicant_membership = null;
}

$applicant_status = $_POST['update_applicant_status'];
if(!$applicant_status)
{
	$applicant_status = null;
}

$applicant_active_date = $_POST['update_applicant_active_date'];
if(!$applicant_active_date)
{
	$applicant_active_date = null;
}

$applicant_expire_date = $_POST['update_applicant_expire_date'];
if(!$applicant_expire_date)
{
	$applicant_expire_date = null;
}

	//set variabel values.
$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

$params = array("i" , $id);
$row = queryRead($query,$params);


$applicant_user_update = $row['username'];
	$user_name = $row['full_name'];
$applicant_user_update_date = date("Y-m-d");

$query2 = "UPDATE applicant SET kategori_applicant = ?, nama = ?, telepon = ?, alamat = ?, applicant_membership = ?, active_date = ?, expire_date = ?, applicant_status = ? WHERE applicant_id = ?";


$params = array("sssssssss" , $applicant_category, $applicant_name, $applicant_phone, $applicant_address, $applicant_membership, $applicant_active_date, $applicant_expire_date, $applicant_status, $applicant_id);
$result = queryExecute($query2,$params);



if($result!=0)
{
/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Pendaftar / Penanggung jawab';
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