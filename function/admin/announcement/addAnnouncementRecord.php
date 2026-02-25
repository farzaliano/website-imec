<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['announcement_title'] !=""  && $_POST['announcement_link'] != "") 
{
	// Inisialisasi
	$announcement_title = $_POST['announcement_title'];

	
	$announcement_image = $_POST['announcement_image'];

	$announcement_link = $_POST['announcement_link'];

	//set variabel values.
	$id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
	$query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);

	$user_create = $row['username'];
	$user_update = $row['username'];
	$announcement_user_create_date = date("Y-m-d");
	$announcement_user_update_date = date("Y-m-d");

	$query = "INSERT INTO announcement (announcement_title, announcement_image, link, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?);";
	$params = array("sssssss" , $announcement_title, $announcement_image, $announcement_link,$user_create,$announcement_user_create_date,$user_update,$announcement_user_update_date);
	$result = queryExecute($query,$params);


	// mysqli_query($dbconn, $query);

	if($result!=0)
	{
		echo "success";
	}
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>