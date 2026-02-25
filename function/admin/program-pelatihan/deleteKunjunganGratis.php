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
	$query = "DELETE FROM program_pelatihan WHERE program_pelatihan_id = ?";
	$params = array("s" , $id);
	$result = queryExecute($query,$params);
	if($result)
  {
    $query = "DELETE FROM program_pelatihan_list_button WHERE program_pelatihan_id = ?";
    $params = array("s" , $id);
    $result = queryExecute($query,$params);

    /*UPDATE AUDIT TRAIL DATA*/
    $id = $_SESSION['id'];
    $query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
    $params = array("i" , $id);
    $row = queryRead($query,$params);
    $user_name = $row['full_name'];
    $audit_trail_action = 'DELETE';
    $audit_trail_data_name = 'Program Pelatihan';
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