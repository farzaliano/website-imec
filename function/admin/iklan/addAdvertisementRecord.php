<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['ads_title'] !=""  && $_POST['ads_link'] != "") 
{
	// Inisialisasi
	$ads_title = $_POST['ads_title'];

	
	$ads_image = $_POST['ads_image'];

	$ads_link = $_POST['ads_link'];

	// $advertisement_status = $_POST['advertisement_status'];

	// $advertisement_active_date = $_POST['advertisement_active_date'];

	// $advertisement_expire_date = $_POST['advertisement_expire_date'];


	// if($advertisement_active_date > $advertisement_expire_date)
	// {
	// 	echo "ERROR_EXPIRE_DATE";
	// 	return false; 
	// }

	//set variabel values.
	$id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
	$query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);

	$user_create = $row['username'];
	$user_update = $row['username'];
	$advertisement_user_create_date = date("Y-m-d");
	$advertisement_user_update_date = date("Y-m-d");

	$query = "INSERT INTO advertisement (ads_title, ads_image, link, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?);";
	$params = array("sssssss" , $ads_title, $ads_image, $ads_link,$user_create,$advertisement_user_create_date,$user_update,$advertisement_user_update_date);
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