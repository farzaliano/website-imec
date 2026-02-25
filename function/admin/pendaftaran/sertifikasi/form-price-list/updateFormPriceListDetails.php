<?php 

session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	// echo $_SESSION["bypass"];
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

$max_length_price = 13; 

if ($_POST['update_formPriceList_value'] !="") 
{

	// Inisialisasi
	$formPriceList_id = $_POST['update_formPriceList_id'];

	$formPriceList_value = $_POST['update_formPriceList_value'];

	$formPriceList_status = $_POST['update_formPriceList_status'];


	if(strlen($formPriceList_value) > $max_length_price)
	{
		echo "ERROR_VALUE_LENGTH";
		return false;
	}

	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
	$query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$user_update = $row['username'];
	$user_update_date = date("Y-m-d");


	$query = "UPDATE price SET price_value = ?, status = ? WHERE price_id = ?";
	$params = array("sss" , $formPriceList_value,$formPriceList_status, $formPriceList_id);

	$result = queryExecute($query,$params);

	$successStatus = true;

	if($result!=0)
	{
		echo("success");
	}

	/* UPDATE EXCECUTE FAILED */
	else
	{
		echo "update failed";
		return false;
	}


}
else
{
	echo "ERROR_FIELD_NULL";
}

?>