<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail";
$audit_id_max = query($query_audit);

if($audit_id_max)
{
	echo "ERROR";
}
else
{
	$audit_id_current = $audit_id_max[0]['auditIdMax'];
	if($audit_id_current > $_SESSION['audit_id_max'])
	{
		echo "CHANGED";
	}
	else
	{
		echo "SAFE";
	}
}

?>