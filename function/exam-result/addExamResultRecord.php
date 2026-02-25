<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['voucher_name'] !="" && $_POST['voucher_info'] != "" && $_POST['voucher_button_name'] != "")
// {
	// Inisialisasi
$voucher_name = $_POST['voucher_name'];

$voucher_info = $_POST['voucher_info'];

$voucher_image = $_POST['voucher_image'];

$voucher_active_date = $_POST['voucher_active_date'];

$voucher_expire_date = $_POST['voucher_expire_date'];

$voucher_status = $_POST['voucher_status'];

// 	//set variabel values.
// $id = $_SESSION['id'];

// 	//GET username berdasarkan id
// $query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
// $params = array("i" , $id);
// $row = queryRead($query,$params);

// $user_create = $row['username'];
// $user_update = $row['username'];
// $voucher_user_create_date = date("Y-m-d");
// $voucher_user_update_date = date("Y-m-d");


$query = "INSERT INTO voucher (voucher_name, voucher_info, voucher_image, voucher_active_date, voucher_expire_date, voucher_status) VALUES (?, ?, ?, ?, ?, ?);";
$params = array("ssssss" , $voucher_name, $voucher_info, $voucher_image, $voucher_active_date, $voucher_expire_date, $voucher_status);
$result = queryExecute($query,$params);



if($result!=0)
{
	echo "success";
}
// }
// else
// {
// 	echo "ERROR_FIELD_NULL";
// }
?>