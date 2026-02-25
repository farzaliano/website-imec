<?php 
session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
	$id = $_POST['id'];
	$side_menu_id = $_POST['side_menu_id'];
	$query = "DELETE FROM membership WHERE membership_id = ?";
	mysqli_query($dbconn, $query);
	$params = array("s" , $id);
	$result = queryExecute($query,$params);



	if($result)
	{
		$query = "DELETE FROM account_information_access WHERE membership_id = ?";
		$params = array("s" , $side_menu_id);
		$result2 = queryExecute($query,$params);
		if($result2)
		{	
			/*UPDATE AUDIT TRAIL DATA*/
			//GET username berdasarkan id
			$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
			$params = array("i" , $id);
			$row = queryRead($query,$params);
			$user_name = $row['full_name'];
			$audit_trail_action = 'DELETE';
			$audit_trail_data_name = 'Tipe Membership';
			$audit_trail_status = '1';
			$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
			$params = array("sssss", $id, $user_name, $audit_trail_data_name,  $audit_trail_action, $audit_trail_status);
			queryExecute($query_audit,$params);

			$query = "DELETE FROM side_menu WHERE side_menu_id = ?";
			mysqli_query($dbconn, $query);
			$params = array("s" , $side_menu_id);
			$result3 = queryExecute($query,$params);
			if($result3)
			{
				echo "success";
				return false;
			}
		}
	}
	
	
	echo "failed to delete";
	
}

?>
