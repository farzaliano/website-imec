<?php 
session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.phpp");
	exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
	$revenue_id = $_POST['id'];

	$id = $_SESSION['id'];
	$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
    $user_name = $row['full_name'];
    $audit_trail_action = 'DELETE';

    $query = "DELETE FROM dynamic_content_revenue WHERE id = ?";
	$params = array("s" , $revenue_id);
	$result = queryExecute($query,$params);

	$query = "DELETE FROM revenue WHERE revenue_id = ?";
	$params = array("s" , $revenue_id);
	$result = queryExecute($query,$params);
	if($result)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'DELETE';
		$audit_trail_data_name = 'Revenue';
		$audit_trail_status = '1';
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