<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['candidate_name'] != '' && $_POST['candidate_email'] != '') 
{
	$applicant_id = $_POST['applicant_id'];

	$candidate_name = $_POST['candidate_name'];

	$candidate_email = $_POST['candidate_email'];

	$candidate_category = $_POST['candidate_category'];

	$candidate_id = nomemberbaru();

	/*EMAIL FORMAT VALIDATION*/
	if (!filter_var($candidate_email, FILTER_VALIDATE_EMAIL)) {
		echo "ERROR_EMAIL_FORMAT";
		return false; 
	}

	/*CHECK IF EMAIL REGISTERED ALREADY*/
	$query = "SELECT email FROM member WHERE email = ?";
	$params = array("s", $candidate_email);
	$result = queryReadAll($query,$params);
	if($result)
	{
		echo "ERROR_EMAIL_EXIST";
		return false;
	}

	//set variabel values.
	$id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);

	$user_create = $row['username'];
	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_create_date = date("Y-m-d");
	$user_update_date = date("Y-m-d");

	$query = "INSERT INTO member(member_id, applicant_id, kategori_member, nama, email) VALUES (?, ?, ?, ?, ?);";
	$params = array("sssss", $candidate_id, $applicant_id, $candidate_category, $candidate_name, $candidate_email);
	$result = queryExecute($query,$params);

	if($result)
	{
		/*ADD VOUCHER TO NEW MEMBER*/
		$voucher_category = 'first member';
		$voucher_receive_date = date("Y-m-d");
		$status = 1;
		$voucherData = query("SELECT voucher_id FROM voucher WHERE voucher_category = '$voucher_category'");
		
		for ($i = 0; $i < count($voucherData); $i++) 
		{
			$query = "INSERT INTO member_voucher (member_id, voucher_id, voucher_receive_date, status) VALUES (?, ?, ?, ?);";
			$params = array("ssss" , $candidate_id, $voucherData[$i]['voucher_id'], $voucher_receive_date, $status);
			$result = queryExecute($query,$params);
		}
		

		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Pendaftar / Penanggung jawab : Kandidat Peserta';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Kandidat Peserta';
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