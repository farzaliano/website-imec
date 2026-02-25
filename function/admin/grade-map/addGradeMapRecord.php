<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['grade_map_genre_id'] !="" && $_POST['grade_map_exam_id'] !="" && $_POST['grade_map_coords'] !="") 
{

	// Inisialisasi
	$grade_map_genre_id = $_POST['grade_map_genre_id'];

	$grade_map_exam_id = $_POST['grade_map_exam_id'];

	$grade_map_coords = $_POST['grade_map_coords'];

	$query = "SELECT syllabus_map_id FROM grade_map WHERE genre_id = ? AND exam_id = ?";
	$params = array("ss" , $grade_map_genre_id, $grade_map_exam_id);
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
	$user_create_date = date("Y-m-d");
	$user_update_date = date("Y-m-d");
	$user_name = $row['full_name'];

	$query = "INSERT INTO grade_map(genre_id, exam_id, coords) VALUES (?, ?, ?);";
	
	$params = array("sss", $grade_map_genre_id, $grade_map_exam_id, $grade_map_coords);
	
	if(queryExecute($query,$params)){	
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Tipe Sertifikasi : Grade Map';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";

	}
	else
	{
		echo "error 1";
	}

}
else
{
	echo "ERROR_FIELD_NULL";
}
?>