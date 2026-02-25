<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['program_pelatihan_title'] !="" && $_POST['program_pelatihan_content'] !="") 
{
	// Inisialisasi
	$program_pelatihan_id = $_POST['program_pelatihan_id'];

	$program_pelatihan_title = $_POST['program_pelatihan_title'];

	if(isset($_POST['arrButtons']))
	{
		$arrButtons = $_POST['arrButtons'];
		$arrUrlButtons = $_POST['arrUrlButtons'];
		$count = count($arrButtons);

	}
	else
	{
		$arrButtons = null;
		$count = 0;
	}


	$program_pelatihan_content = $_POST['program_pelatihan_content'];

	$program_pelatihan_status = $_POST['update_kunjunganGratis_status'];

	$program_pelatihan_active_date = $_POST['update_kunjunganGratis_active_date'];

	$program_pelatihan_expire_date = $_POST['update_kunjunganGratis_expire_date'];


	if($program_pelatihan_active_date > $program_pelatihan_expire_date)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}


	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$program_pelatihan_user_update = $row['username'];
	$user_name = $row['full_name'];
	$program_pelatihan_user_update_date = date("Y-m-d");


	$query = "UPDATE program_pelatihan SET program_pelatihan_title = ?,  program_pelatihan_content = ?, active_date = ?, expire_date = ?,status = ?, user_update = ?, user_update_date = ? WHERE program_pelatihan_id = ?";
	$params = array("ssssssss" , $program_pelatihan_title, $program_pelatihan_content, $program_pelatihan_active_date,$program_pelatihan_expire_date, $program_pelatihan_status, $program_pelatihan_user_update, $program_pelatihan_user_update_date, $program_pelatihan_id);
	if(queryExecute($query,$params))
	{


		// $last_id = mysqli_insert_id($dbconn);
		$query = "DELETE FROM program_pelatihan_list_button WHERE program_pelatihan_id = ?";
		mysqli_query($dbconn, $query);
		$params = array("s" , $program_pelatihan_id);
		queryExecute($query,$params);

	//for buttons

		// $count = count($arrButtons);
		// if($count == 0)
		// {
		// 	echo "success";
		// 	exit();
		// }
		if($count > 0)
		{
			for ($i = 0; $i < $count; $i++) {
				$query = "INSERT INTO program_pelatihan_list_button(program_pelatihan_id, program_pelatihan_button_title,program_pelatihan_url) VALUES (?, ?, ?);";
				$params = array("sss" , $program_pelatihan_id, $arrButtons[$i], $arrUrlButtons[$i]);
				if(!queryExecute($query,$params))
				{
					echo "error detail";
					exit();
				}
			}
			// echo "success";
			// exit();
		}
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Program Pelatihan';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo "success";
	}
	else
	{
		echo "error 1";
		exit();
	}

	// echo "success";
}


else
{
	echo "ERROR_FIELD_NULL";
}

?>