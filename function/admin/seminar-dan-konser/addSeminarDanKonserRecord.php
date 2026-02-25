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
	$seminar_dan_konser_category = $_POST['seminar_dan_konser_category'];

	$seminar_dan_konser_title = $_POST['seminar_dan_konser_title'];

	$seminar_dan_konser_content = $_POST['seminar_dan_konser_content'];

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

	$seminar_dan_konser_status = $_POST['seminarDanKonser_status'];

	$seminar_dan_konser_active_date = $_POST['seminarDanKonser_active_date'];

	$seminar_dan_konser_expire_date = $_POST['seminarDanKonser_expire_date'];


	if($seminar_dan_konser_active_date > $seminar_dan_konser_expire_date)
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
	$seminar_dan_konser_user_create_date = date("Y-m-d");
	$seminar_dan_konser_user_update_date = date("Y-m-d");
	// $seminar_dan_konser_category = '23';

	//get last position
	$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM seminar_dan_konser WHERE seminar_dan_konser_category = '$seminar_dan_konser_category'");
	$row = mysqli_fetch_array($result);
	$position = $row['lastPos'] + 1;

	$query = "INSERT INTO seminar_dan_konser(seminar_dan_konser_title, seminar_dan_konser_content, seminar_dan_konser_category, status, active_date, expire_date, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ? ,?, ?, ?, ?, ?, ?, ?, ?);";
	
	$params = array("sssssssssss" , $seminar_dan_konser_title, $seminar_dan_konser_content, $seminar_dan_konser_category, $seminar_dan_konser_status,$seminar_dan_konser_active_date,$seminar_dan_konser_expire_date,$position,$user_create,$seminar_dan_konser_user_create_date,$user_update, $seminar_dan_konser_user_update_date);
	
	if(queryExecute($query,$params)){
		$last_id = mysqli_insert_id($dbconn);


		// if($count == 0)
		// {
		// 	echo "success";
		// 	exit();
		// }
		if($count > 0)
		{
			for ($i = 0; $i < $count; $i++) {
				$query = "INSERT INTO seminar_dan_konser_list_button(seminar_dan_konser_id, seminar_dan_konser_button_title,seminar_dan_konser_url) VALUES (?, ?, ?);";
				$params = array("sss" , $last_id, $arrButtons[$i], $arrUrlButtons[$i]);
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
	$audit_trail_action = 'ADD';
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