<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_member_exam_result_file'] !="" && $_POST['update_member_exam_result_applicant'] != "") 
{
	// Inisialisasi
	$member_exam_result_id = $_POST['update_member_exam_result_id'];

	$member_exam_result_date = $_POST['update_member_exam_result_date'];
	
	$member_exam_result_file = $_POST['update_member_exam_result_file'];
    
    $member_exam_result_applicant = $_POST['update_member_exam_result_applicant'];

	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	
	
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");

	$query2 = "UPDATE member_exam_result SET applicant_id = ?, member_exam_result_date = ?, file_id = ?, user_update = ?, user_update_date = ? WHERE member_exam_result_id = ?";
	
	
	$params = array("ssssss" , $member_exam_result_applicant, $member_exam_result_date, $member_exam_result_file,$user_update,$user_update_date,$member_exam_result_id);
	$result = queryExecute($query2,$params);

// echo $newFile1;
	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Exam Result';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";
	}
	else{
		echo "update failed";
	}

}




else
{
	echo "ERROR_FIELD_NULL";
}

?>