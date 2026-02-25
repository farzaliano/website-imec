<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['prosedur_title'] !="" && $_POST['prosedur_info'] !="") 
// {

$successStatus = true;

$prosedur_title = $_POST['prosedur_title'];

if($_POST['prosedur_file'])
{
	$prosedur_file = $_POST['prosedur_file'];
}
else
{
	$prosedur_file = null;
}

if($_POST['prosedur_image'] != null)
{
	$date = date('d-m-Y');
	$namaData = "prosedur";
	$prosedur_image = $date."-".$namaData."-".$_POST['prosedur_image'];
	rename("../../../img/prosedur/".$_POST['prosedur_image'], "../../../img/prosedur/".$prosedur_image);
}
else
{
	$prosedur_image = null;
}


$prosedur_info = $_POST['prosedur_info'];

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
$prosedur_user_create_date = date("Y-m-d");
$prosedur_user_update_date = date("Y-m-d");

$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM prosedur");
$row = mysqli_fetch_array($result);
$position = $row['lastPos'] + 1;

$query = "INSERT INTO prosedur(prosedur_title, file_id, prosedur_image, prosedur_info, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?);";
$params = array("sssssssss" , $prosedur_title, $prosedur_file, $prosedur_image, $prosedur_info, $position,$user_create,$prosedur_user_create_date,$user_update, $prosedur_user_update_date);

if(queryExecute($query,$params))
{
	$last_id = mysqli_insert_id($dbconn);

	if($count != 0)
	{
		for ($i = 0; $i < $count; $i++) {
			$query = "INSERT INTO prosedur_list_button(prosedur_id, prosedur_title_button,prosedur_url) VALUES (?, ?, ?);";
			$params = array("sss" , $last_id, $arrButtons[$i], $arrUrlButtons[$i]);
			if(!queryExecute($query,$params))
			{
				$successStatus = false;
				echo "error detail";
				exit();
			}
		}
	}


}
else
{
	echo "error 1";
	exit();
}

if($successStatus)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'ADD';
	$audit_trail_data_name = 'Sertifikasi : Prosedur';
	$audit_trail_status = '1';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);
	echo "success";
}

	// 
// }
// else
// {
// 	echo "ERROR_FIELD_NULL";
// }
?>