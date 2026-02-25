<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['reward_point'] !="") 
{
// Inisialisasi
$applicant_id = $_POST['applicant_id'];

$reward_point = $_POST['reward_point'];

$reward_receive_date = date("Y-m-d");


$query = "INSERT INTO applicant_reward (applicant_id, reward_point, reward_receive_date) VALUES (?, ?, ?);";
$params = array("sss" , $applicant_id, $reward_point, $reward_receive_date);
$result = queryExecute($query,$params);



if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
		$id = $_SESSION['id'];
	$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
	$user_name = $row['full_name'];
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Pendaftar / Penanggung jawab : Reward';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
	echo "success";
}
}
else
{
	echo "ERROR_FIELD_NULL";
}

?>