<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['seminar_dan_konser_content'] !="") 
{
	// Inisialisasi
	$seminar_dan_konser_id = $_POST['seminar_dan_konser_id'];

	$seminar_dan_konser_title = $_POST['seminar_dan_konser_title'];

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


	$seminar_dan_konser_content = $_POST['seminar_dan_konser_content'];

	$seminar_dan_konser_status = $_POST['update_seminarDanKonser_status'];

	$seminar_dan_konser_active_date = $_POST['update_seminarDanKonser_active_date'];

	$seminar_dan_konser_expire_date = $_POST['update_seminarDanKonser_expire_date'];


	if($seminar_dan_konser_active_date > $seminar_dan_konser_expire_date)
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
	

	$seminar_dan_konser_user_update = $row['username'];
	$user_name = $row['full_name'];
	$seminar_dan_konser_user_update_date = date("Y-m-d");


	$query = "UPDATE seminar_dan_konser SET seminar_dan_konser_title = ?,  seminar_dan_konser_content = ?, active_date = ?, expire_date = ?,status = ?, user_update = ?, user_update_date = ? WHERE seminar_dan_konser_id = ?";
	$params = array("ssssssss" , $seminar_dan_konser_title, $seminar_dan_konser_content, $seminar_dan_konser_active_date,$seminar_dan_konser_expire_date, $seminar_dan_konser_status, $seminar_dan_konser_user_update, $seminar_dan_konser_user_update_date, $seminar_dan_konser_id);
	if(queryExecute($query,$params)){


		// $last_id = mysqli_insert_id($dbconn);
		$query = "DELETE FROM seminar_dan_konser_list_button WHERE seminar_dan_konser_id = ?";
		mysqli_query($dbconn, $query);
		$params = array("s" , $seminar_dan_konser_id);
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
				$query = "INSERT INTO seminar_dan_konser_list_button(seminar_dan_konser_id, seminar_dan_konser_button_title,seminar_dan_konser_url) VALUES (?, ?, ?);";
				$params = array("sss" , $seminar_dan_konser_id, $arrButtons[$i], $arrUrlButtons[$i]);
				if(!queryExecute($query,$params))
				{
					echo "error detail";
					exit();
				}
			}
			// echo "success";
			// exit();
		}
	}
	else
	{
		echo "error 1";
		exit();
	}

	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Event';
	$audit_trail_status = '1';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);
	echo "success";
}


else
{
	echo "ERROR_FIELD_NULL";
}

?>