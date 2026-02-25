<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_grade_map_teori_coords'] !="") 
{

	// Inisialisasi
	$update_grade_map_teori_id = $_POST['update_grade_map_teori_id'];

	$update_grade_map_teori_exam_id = $_POST['update_grade_map_teori_exam_id'];

	$update_grade_map_teori_coords = $_POST['update_grade_map_teori_coords'];

	
	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";


	$params = array("i" , $id);
	$row = queryRead($query,$params);
	
	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");

	$query = "UPDATE teori_musik_grade_map_detail SET coords = ? WHERE teori_musik_grade_map_id = ? AND exam_id = ?";
	$params = array("sss" , $update_grade_map_teori_coords, $update_grade_map_teori_id, $update_grade_map_teori_exam_id);

	$result = queryExecute($query,$params);


	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Grade Map Teori Musik';
		$audit_trail_status = '1';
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



}
else
{
	echo "ERROR_FIELD_NULL";
}

?>