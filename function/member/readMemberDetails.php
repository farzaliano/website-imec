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

	$query1 = "SELECT m.member_id, kategori_applicant, kategori_member,  m.applicant_id, m.nama as member_name, m.telepon as member_phone, m.alamat as member_address, m.email as member_email, m.password as member_password, m.active_date as member_active_date, m.expire_date as member_expire_date, member_status, member_membership, membership_name, a.nama as applicant_name, a.email as applicant_email, a.telepon as applicant_phone, sum(reward_point) as total_reward from member m left join applicant a on(m.applicant_id = a.applicant_id) left join  member_reward r on(m.member_id = r.member_id) left join membership s on(m.member_membership = s.membership_id) WHERE m.member_id = ?";
	$params1 = array("s" , $id);
	if($row1 = queryReadAll($query1,$params1)) {
		$result1 = $row1;
	}

	$query2 = "SELECT * FROM member_voucher m join voucher v on(m.voucher_id = v.voucher_id) WHERE member_id = ? AND status = '1' AND voucher_expire_date >= '$currentDate'";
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