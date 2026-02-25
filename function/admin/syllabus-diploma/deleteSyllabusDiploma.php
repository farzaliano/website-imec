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
	$query = "DELETE FROM syllabus_diploma WHERE syllabus_diploma_id = ?";
	$params = array("s" , $id);
	$result = queryExecute($query,$params);
	if($result)
  {
    $query = "DELETE FROM syllabus_diploma_detail WHERE syllabus_diploma_id = ?";
    $params = array("s" , $id);
    $result = queryExecute($query,$params);
    if($result)
    {
      /*UPDATE AUDIT TRAIL DATA*/
      //set variabel values.
      $id = $_SESSION['id'];
      $query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM detail_admin WHERE id = ?";
      $params = array("i" , $id);
      $row = queryRead($query,$params);
      $user_name = $row['full_name'];
      $audit_trail_action = 'DELETE';
      $audit_trail_data_name = 'Silabus Diploma';
      $audit_trail_status = '1';
      $query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
      $params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
      queryExecute($query_audit,$params);
      echo "success";
    }

  }

  else
  {
    echo "failed to delete";
  }

  
}

?>