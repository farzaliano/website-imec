<?php 

session_start();
include('../../query.php');
include('../../dbc.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{
	$id = $_POST['id'];

	$query = "SELECT i.membership_id, membership_name, daftar_jadwal_ujian, exam_result, exam_schedule, exam_reports, appointment_detail, ubah_data_akun, reward_points, voucher FROM account_information_access i join membership g on(i.membership_id = g.membership_id) WHERE i.membership_id = ?";
	$params = array("s" , $id);
	if($row = queryRead($query,$params)) {
		$response = $row;
	}
	else
	{
		$response['status'] = 200;
		$response['message'] = "Data not found.!";
	}

	// displaying JSON data
	echo json_encode($response);
	
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request.!";
}

?>