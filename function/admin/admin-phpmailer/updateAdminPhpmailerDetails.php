<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_adminPhpmailer_email'] !="" && $_POST['update_adminPhpmailer_password'] !="" && $_POST['update_adminPhpmailer_email_receive'] !="") 
{

	$phpmailer_id = $_POST['update_adminPhpmailer_id'];

	$update_adminPhpmailer_email = $_POST['update_adminPhpmailer_email'];

	$update_adminPhpmailer_password = $_POST['update_adminPhpmailer_password'];

	$update_adminPhpmailer_email_receive = $_POST['update_adminPhpmailer_email_receive'];

	if ((!filter_var($update_adminPhpmailer_email, FILTER_VALIDATE_EMAIL))) {
		echo "ERROR_EMAIL_FORMAT";
		return false; 
	}

	if ((!filter_var($update_adminPhpmailer_email_receive, FILTER_VALIDATE_EMAIL))) {
		echo "ERROR_EMAIL_FORMAT";
		return false; 
	}

	$query = "UPDATE phpmailer SET email = ?,  password = ?, receive_email = ? WHERE phpmailer_id = ?";
	$params = array("ssss" , $update_adminPhpmailer_email, $update_adminPhpmailer_password, $update_adminPhpmailer_email_receive, $phpmailer_id);
	$result = queryExecute($query,$params);

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$id = $_SESSION['id'];
		$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);
		$user_name = $row['full_name'];
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Email Admin PHPMailer';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		echo("success");
	}
	/* UPDATE EXCECUTE FAILED */
	else
	{
		echo "update failed";
		return false;
	}
}
else
{
	echo "ERROR_FIELD_NULL";
}

?>