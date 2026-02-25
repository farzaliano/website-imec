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


if ($_POST['formProductList_name'] !="") 
{

	// Inisialisasi

	$formProductList_name = $_POST['formProductList_name'];

	$formProductList_status = $_POST['formProductList_status'];

	$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM product");
	$row = mysqli_fetch_array($result);
	$position = $row['lastPos'] + 1;


	$query = "INSERT INTO product(product_name, status, position) VALUES (?, ?, ?);";
	
	$params = array("sss", $formProductList_name, $formProductList_status, $position);


	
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