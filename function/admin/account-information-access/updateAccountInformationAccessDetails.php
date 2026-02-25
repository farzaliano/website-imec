<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


// Inisialisasi
$membership_id = $_POST['membership_id'];

$daftar_jadwal_ujian = $_POST['daftar_jadwal_ujian'];

$exam_result = $_POST['exam_result'];

$exam_schedule = $_POST['exam_schedule'];

$exam_reports = $_POST['exam_reports'];

$appointment_detail = $_POST['appointment_detail'];

$ubah_data_akun = $_POST['ubah_data_akun'];

$reward_points = $_POST['reward_points'];

$voucher = $_POST['voucher'];


	//set variabel values.
$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);
$user_update = $row['username'];
$user_update_date = date("Y-m-d");
$user_name = $row['full_name'];

$query = "UPDATE account_information_access SET daftar_jadwal_ujian = ?,  exam_result = ?, exam_schedule = ?, exam_reports = ?, appointment_detail = ?, ubah_data_akun = ?, reward_points = ?, voucher = ? WHERE membership_id = ?";
$params = array("sssssssss" , $daftar_jadwal_ujian, $exam_result, $exam_schedule, $exam_reports, $appointment_detail, $ubah_data_akun, $reward_points, $voucher, $membership_id);

$result = queryExecute($query,$params);



if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Hak Akses Informasi Akun';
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




?>