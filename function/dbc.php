<?php  

$host = 'localhost';
$username = 'root';
$password = '';
$database_name = 'db_imec';

$dbconn = mysqli_connect($host, $username, $password, $database_name);

if (!$dbconn)
{
	die("Failed to connect: " . mysqli_connect_error());
	echo "<script>alert('Connection has been stopped');</script>";
	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
	exit;
}
mysqli_query($dbconn ,"SET SESSION time_zone = '+7:00'");
mysqli_query($dbconn, "SET SESSION wait_timeout = 300");
?>