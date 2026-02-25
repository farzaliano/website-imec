<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	//header("Location: ../../../i-mec-org/signin.php");
	echo "CHANGED";
	exit;
}

$audit_trail_data_name = $_POST['audit_trail_data_name'];
$audit_id_max_data = $_POST['audit_id_max'];
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);

if(!$audit_id_max)
{
	echo "ERROR";
}
else
{
	$audit_id_current = $audit_id_max[0]['auditIdMax'];
	if($audit_id_current != $audit_id_max_data)
	{
		echo "CHANGED";
	}
	else
	{
		echo "UNCHANGED";
	}
}

?>