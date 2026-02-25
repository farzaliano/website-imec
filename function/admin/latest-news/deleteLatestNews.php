<?php 
session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
	$audit_trail_action = 'DELETE';
	$audit_trail_data_name = 'Berita Baru';
	$audit_trail_status = '1';

	$latest_news_id = $_POST['id'];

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


	$query = "DELETE FROM latest_news WHERE latest_news_id = ?";
	$params = array("s" , $latest_news_id);
	$result = queryExecute($query,$params);
	if($result)
	{
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
  		echo "success";
	}
  	else
  	{
  		echo "failed to delete";
  	}
  
}

?>