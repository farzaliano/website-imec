<?php  

$connect = new PDO('mysql:host=localhost;dbname=imec_database', 'root', '');

if (!$connect)
{
	echo "<script>alert('Connection has been stopped');</script>";
}



?>