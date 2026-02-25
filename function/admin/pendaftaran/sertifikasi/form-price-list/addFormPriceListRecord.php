<?php 

session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

$max_length_price = 13; 

if ($_POST['formPriceList_value'] !="") 
{

	// Inisialisasi

	$formPriceList_value = $_POST['formPriceList_value'];

	$formPriceList_status = $_POST['formPriceList_status'];



	if(strlen($formPriceList_value) > $max_length_price)
	{
		echo "ERROR_VALUE_LENGTH";
		return false;
	}
	//set variabel values.
	// $id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
	// $query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	// $params = array("i" , $id);
	// $row = queryRead($query,$params);

	// $user_create = $row['username'];
	// $user_update = $row['username'];
	// $user_create_date = date("Y-m-d");
	// $user_update_date = date("Y-m-d");


	$query = "INSERT INTO price(price_value, status) VALUES (?, ?);";
	
	$params = array("ss", $formPriceList_value, $formPriceList_status);

	$successStatus = true;
	
	if(queryExecute($query,$params)){

		echo "success";
	}


	else
	{
		echo "error";
		// exit();
	}

	// echo "success";
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>