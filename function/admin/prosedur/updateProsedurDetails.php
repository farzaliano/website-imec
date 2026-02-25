<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['update_prosedur_title'] !=""  && $_POST['update_prosedur_info'] !="") 
// {
$successStatus = true;

$prosedur_id = $_POST['update_prosedur_id'];

$prosedur_title = $_POST['update_prosedur_title'];

if($_POST['update_prosedur_file'])
{
	$update_prosedur_file = $_POST['update_prosedur_file'];
}
else
{
	$update_prosedur_file = null;
}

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

$prosedur_image = $_POST['update_prosedur_image'];

if($_POST['update_prosedur_image'] != null)
{
	$date = date('d-m-Y');
	$namaData = "prosedur";
	if ( false === strpos( $_POST['update_prosedur_image'], $namaData ) ){
		$prosedur_image = $date."-".$namaData."-".$_POST['update_prosedur_image'];
		rename("../../../img/prosedur/".$_POST['update_prosedur_image'], "../../../img/prosedur/".$prosedur_image);
	} 
}



$prosedur_info = $_POST['update_prosedur_info'];

$id = $_SESSION['id'];
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

$params = array("i" , $id);
$row = queryRead($query,$params);


$prosedur_user_update = $row['username'];
$user_name = $row['full_name'];
$prosedur_user_update_date = date("Y-m-d");

$query = "UPDATE prosedur SET prosedur_title = ?, file_id = ?, prosedur_image = ?, prosedur_info = ?, user_update = ?, user_update_date = ? WHERE prosedur_id = ?";
$params = array("sssssss" , $prosedur_title, $update_prosedur_file, $prosedur_image, $prosedur_info,$prosedur_user_update, $prosedur_user_update_date, $prosedur_id);
if(queryExecute($query,$params))
{

	$query = "DELETE FROM prosedur_list_button WHERE prosedur_id = ?";
	mysqli_query($dbconn, $query);
	$params = array("s" , $prosedur_id);
	queryExecute($query,$params);

	//for buttons
	if($count != 0)
	{
		for ($i = 0; $i < $count; $i++) {
			$query = "INSERT INTO prosedur_list_button(prosedur_id, prosedur_title_button,prosedur_url) VALUES (?, ?, ?);";
			$params = array("sss" , $prosedur_id, $arrButtons[$i], $arrUrlButtons[$i]);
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
	$successStatus = false;
	echo "error 1";
	exit();
}

if($successStatus)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Sertifikasi : Prosedur';
	$audit_trail_status = '1';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);
	echo "success";
}

// }


// else
// {
// 	echo "ERROR_FIELD_NULL";
// }

?>