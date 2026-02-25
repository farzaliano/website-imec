<?php 
session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
	$id = $_POST['id'];

	$query = "DELETE FROM applicant WHERE applicant_id = ?";
	$params = array("s" , $id);
	$result = queryExecute($query,$params);
	
    $query2 = "DELETE FROM applicant_reward WHERE applicant_id = ?";
	$params2 = array("s" , $id);
	$result2 = queryExecute($query2,$params2);

    $query3 = "DELETE FROM applicant_voucher WHERE applicant_id = ?";
	$params3 = array("s" , $id);
	$result3 = queryExecute($query3,$params3);

	$query4= "UPDATE member SET applicant_id = NULL WHERE applicant_id = ?";
	$params4 = array("s" , $id);
	$result4 = queryExecute($query4,$params4);

	if($result)
	{
		/*UPDATE AUDIT TRAIL DATA*/
			$id = $_SESSION['id'];
	$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
	$user_name = $row['full_name'];
		$audit_trail_action = 'DELETE';
		$audit_trail_data_name = 'Pendaftar / Penanggung jawab';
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
