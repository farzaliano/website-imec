<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}
 
 
if ($_POST['grade_map_teori_exam_id'] !="" && $_POST['grade_map_teori_coords'] !="") 
{


	// Inisialisasi
	$teori_musik_grade_map_teori_id = 1; /*TEMP STATIS*/

	$grade_map_teori_exam_id = $_POST['grade_map_teori_exam_id'];

	$grade_map_teori_coords = $_POST['grade_map_teori_coords'];


	$query = "SELECT exam_id FROM teori_musik_grade_map_detail WHERE teori_musik_grade_map_id = ? AND exam_id = ?";
	$params = array("ss" , $teori_musik_grade_map_teori_id, $grade_map_teori_exam_id);
	$row = queryReadAll($query,$params);
	if($row)
	{
		echo "GRADE_MAP_EXIST";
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



	$query = "INSERT INTO teori_musik_grade_map_detail(teori_musik_grade_map_id,exam_id, coords) VALUES (?, ?, ?);";
	
	$params = array("sss", $teori_musik_grade_map_teori_id, $grade_map_teori_exam_id, $grade_map_teori_coords);
	
	if(queryExecute($query,$params))
	{	
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Grade Map Teori Musik';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";

	}
	else
	{
		echo "error 1";
		// exit();
	}

	// echo "success";
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>