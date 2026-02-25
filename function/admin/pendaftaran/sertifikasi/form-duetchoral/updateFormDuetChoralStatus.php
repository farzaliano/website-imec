<?php 
session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"]))
{
   header("Location: ../../../../../i-mec-org/signout-page.php");
   exit;
}

if (isset($_POST['id']) && isset($_POST['id']) != "") 
{
   $id = $_POST['id'];
   $status  = $_POST['status'];
   // $query = "DELETE FROM genre WHERE genre_status = ?";
   $query = "UPDATE form_duetchoral SET payment_status = ? WHERE form_duetchoral_id = ?";
   mysqli_query($dbconn, $query);
   $params = array("ss" , $status, $id);
   $result = queryExecute($query,$params);
   if($result)
   {
      /*UPDATE AUDIT TRAIL DATA*/
         $id = $_SESSION['id'];
   $query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
   $params = array("i" , $id);
   $row = queryRead($query,$params);
   $user_name = $row['full_name'];
      $audit_trail_action = 'UPDATE';
      $audit_trail_data_name = 'Pendaftaran : Sertifikasi : Form Duet and Choral';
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
