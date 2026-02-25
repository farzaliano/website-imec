<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// $i = 1;

// echo $_POST['update_cart_item_count'];

if ($_POST['update_cart_name'] !="" && $_POST['update_cart_email'] !="" && $_POST['update_cart_phone'] !="" && $_POST['update_cart_address'] !="" && $_POST['update_cart_post_code'] !="") 
{


	// Inisialisasi
	$cart_id = $_POST['update_cart_id'];

	$update_cart_name = $_POST['update_cart_name'];

	$update_cart_email = $_POST['update_cart_email'];

	$update_cart_phone = $_POST['update_cart_phone'];

	$update_cart_address = $_POST['update_cart_address'];

	$update_cart_post_code = $_POST['update_cart_post_code'];

	$update_cart_status = $_POST['update_cart_status'];

	/*IF NEW QTY LARGER THAN CURRENT QTY*/
	// for ($i = 1; $i <= $_POST['update_cart_item_count']; $i++) 
	// {
	// 	if($_POST['update_cart_quantity_'.$i] > $_POST['current_cart_quantity_'.$i])
	// 	{
	// 		echo "ERROR_ITEM_QUANTITY";
	// 		return false; 
	// 	}
	// }

	for ($i = 1; $i <= $_POST['update_cart_item_count']; $i++) 
	{
		if($_POST['update_cart_quantity_'.$i] <= 0)
		{
			echo "ERROR_NULL_ITEM_QUANTITY";
			return false; 
		}
	}

	if ((!filter_var($update_cart_email, FILTER_VALIDATE_EMAIL))) {
		echo "ERROR_EMAIL_FORMAT";
		return false; 
	}




	// //set variabel values.
	// $id = $_SESSION['id'];
	// //ambil username berdasarkan id
	// $query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	// $params = array("i" , $id);
	// $row = queryRead($query,$params);
	

	// $user_update = $row['username'];
	// $user_update_date = date("Y-m-d");


	$query = "UPDATE cart SET nama_pemesan = ?,  email = ?, no_telp = ?, alamat = ?, kodepos = ?, status = ? WHERE cart_id = ?";
	$params = array("sssssss" , $update_cart_name, $update_cart_email, $update_cart_phone, $update_cart_address, $update_cart_post_code, $update_cart_status, $cart_id);

	$result = queryExecute($query,$params);

	$successStatus = true;

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$id = $_SESSION['id'];
		$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);
		$user_name = $row['full_name'];
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Penjualan Belanja Online';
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

	for ($i = 1; $i <= $_POST['update_cart_item_count']; $i++) 
	{
		$query = "UPDATE cart_detail SET quantity = ? WHERE cart_detail_id = ?";
		$params = array("ss" , $_POST['update_cart_quantity_'.$i], $_POST['update_cart_detail_id_'.$i]);

		$result = queryExecute($query,$params);
	}

// if($successStatus)
// {
// 	echo("success");
// }
	
// }

}
else
{
	echo "ERROR_FIELD_NULL";
}

?>