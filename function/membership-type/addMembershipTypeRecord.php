<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

/*SET AUDIT TRAIL DATA*/
// $audit_trail_action = 'ADD';
// $audit_trail_data_name = 'Tipe Membership';
// $audit_trail_status = '1';

// Inisialisasi
$membership_name = $_POST['membershipType_name'];

$membership_fee = $_POST['membershipType_fee'];

$membership_info = $_POST['membershipType_info'];

$membership_status = $_POST['membershipType_status'];

$all_result =  1;

//set variabel values.
$id = $_SESSION['id'];

//GET username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);

$user_create = $row['username'];
$user_update = $row['username'];
$user_create_date = date("Y-m-d");
$user_update_date = date("Y-m-d");
$user_name = $row['full_name'];

$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM side_menu");
$row = mysqli_fetch_array($result);
$position = $row['lastPos'] + 1;

$query = "INSERT INTO side_menu (revenue_id, side_menu_name, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?);";
$params = array("sssssss" , '5', $membership_name, $position, $user_create, $user_create_date, $user_update, $user_update_date);

if(!queryExecute($query,$params))
{
	$all_result = 0;
}

$last_id = mysqli_insert_id($dbconn);

// $result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM membership ");
// $row = mysqli_fetch_array($result);
// $position = $row['lastPos'] + 1;


$query = "INSERT INTO membership (membership_name, membership_fee, membership_info, position, user_create, user_create_date, user_update, user_update_date, side_menu_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
$params = array("ssssssssss" , $membership_name, $membership_fee, $membership_info, $position, $user_create, $user_create_date, $user_update, $user_update_date, $last_id, $membership_status);

if(!queryExecute($query,$params))
{
	$all_result = 0;
}

$last_id = mysqli_insert_id($dbconn);

$query = "INSERT INTO account_information_access (membership_id, daftar_jadwal_ujian, exam_result, exam_schedule, exam_reports, appointment_detail, ubah_data_akun, reward_points, voucher) VALUES (?, '0','0','0','0','0','0','0','0');";
$params = array("s" , $last_id);

if(!queryExecute($query,$params))
{
	$all_result = 0;
}

if($all_result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Tipe Membership';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

	echo "success";
}

?>