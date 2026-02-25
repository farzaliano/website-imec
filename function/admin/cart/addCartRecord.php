<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


if ($_POST['add_cart_item_quantity'] > 0) 
{
	// Inisialisasi
	$cart_id = $_POST['update_cart_id_add'];

	$item_id = $_POST['add_cart_item_id'];

	$item_price = $_POST['add_cart_item_price'];

	$item_discount = $_POST['add_cart_item_discount'];

	$cart_quantity = $_POST['add_cart_item_quantity'];


	$query = "INSERT INTO cart_detail(cart_id, item_id, quantity, potongan, harga) VALUES (?, ?, ?, ?, ?);";
	
	$params = array("sssss", $cart_id, $item_id, $cart_quantity, $item_discount, $item_price);

	if(queryExecute($query,$params))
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
		echo "SUCCESS";

	}
	else
	{
		echo "error";

	}

}
else
{
	echo "ERROR_FIELD_NULL";
}
?>