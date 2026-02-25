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
	$program_pelatihan_category = $_POST['program_pelatihan_category'];

	$program_pelatihan_title = $_POST['program_pelatihan_title'];

	$program_pelatihan_content = $_POST['program_pelatihan_content'];

	if(isset($_POST['arrButtons']))
	{
		$arrButtons = $_POST['arrButtons'];
		$arrUrlButtons = $_POST['arrUrlButtons'];

		//for buttons
		$count = count($arrButtons);
	}
	else
	{

		$arrButtons = null;
		//for buttons
		$count = 0;
	}

	$program_pelatihan_status = $_POST['kunjunganGratis_status'];

	$program_pelatihan_active_date = $_POST['kunjunganGratis_active_date'];

	$program_pelatihan_expire_date = $_POST['kunjunganGratis_expire_date'];


	if($program_pelatihan_active_date > $program_pelatihan_expire_date)
	{
		echo "ERROR_EXPIRE_DATE";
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
	$program_pelatihan_user_create_date = date("Y-m-d");
	$program_pelatihan_user_update_date = date("Y-m-d");
	// $program_pelatihan_category = '23';

	//get last position
	$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM program_pelatihan WHERE program_pelatihan_category = '$program_pelatihan_category'");
	$row = mysqli_fetch_array($result);
	$position = $row['lastPos'] + 1;

	$query = "INSERT INTO program_pelatihan(program_pelatihan_title, program_pelatihan_content, program_pelatihan_category, status, active_date, expire_date, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ? ,?, ?, ?, ?, ?, ?, ?, ?);";
	
	$params = array("sssssssssss" , $program_pelatihan_title, $program_pelatihan_content, $program_pelatihan_category, $program_pelatihan_status,$program_pelatihan_active_date,$program_pelatihan_expire_date,$position,$user_create,$program_pelatihan_user_create_date,$user_update, $program_pelatihan_user_update_date);
	
	if(queryExecute($query,$params))
	{
		$last_id = mysqli_insert_id($dbconn);


		// if($count == 0)
		// {
		// 	echo "success";
		// 	exit();
		// }
		if($count > 0)
		{
			for ($i = 0; $i < $count; $i++) {
				$query = "INSERT INTO program_pelatihan_list_button(program_pelatihan_id, program_pelatihan_button_title,program_pelatihan_url) VALUES (?, ?, ?);";
				$params = array("sss" , $last_id, $arrButtons[$i], $arrUrlButtons[$i]);
				if(!queryExecute($query,$params))
				{
					echo "error detail";
					exit();
				}
			}
			
			// exit();
		}

		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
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
		// exit();
	}

	// echo "success";
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>