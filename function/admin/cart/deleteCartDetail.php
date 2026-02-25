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

	$id = $_POST['id'];

	$query = "DELETE FROM cart_detail WHERE cart_detail_id = ?";
	$params = array("s" , $id);
	$result = queryExecute($query,$params);

// 	$query2 = "SELECT cart_detail_id FROM cart_detail";
// 	$result2 = query($query2);
// 	if(empty($result2))
// 	{
// 		$query3 = "ALTER TABLE cart_detail AUTO_INCREMENT = 1";
// 		mysqli_query($dbconn, $query3);
// 	}
	
	if($result)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$id = $_SESSION['id'];
		$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);
		$user_name = $row['full_name'];
		$audit_trail_action = 'DELETE';
		$audit_trail_data_name = 'Penjualan Belanja Online - Barang';
		$audit_trail_status = '0';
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