<?php 

session_start();
include('../query.php');
include('../dbc.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{

	$id = $_POST['id'];
	$currentDate = date("Y-m-d");
	$result1 = [];
	$result2 = [];

	$query1 = "SELECT m.applicant_id, m.nama as applicant_name, m.email as applicant_email, m.telepon as applicant_phone, m.alamat as applicant_address, m.password as applicant_password, m.active_date as applicant_active_date, m.expire_date as applicant_expire_date, applicant_status, applicant_membership, membership_name, kategori_applicant, sum(reward_point) as total_reward from applicant m left join  applicant_reward r on(m.applicant_id = r.applicant_id) left join membership s on(m.applicant_membership = s.membership_id) WHERE m.applicant_id = ?";
	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}

	$query2 = "SELECT * FROM applicant_voucher m join voucher v on(m.voucher_id = v.voucher_id) WHERE applicant_id = ? AND status = '1' AND voucher_expire_date >= '$currentDate'";
	$params2 = array("s" , $id);
	if($row2 = queryReadAll($query2,$params2)) {
		$result2 = $row2;
	}

	$vouchers = count($result2);
	$voucher_count = array('voucher_count'=>$vouchers);

	$result = array_merge($result1,$result2,$voucher_count);

	// displaying JSON data
	echo json_encode($result);


	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>