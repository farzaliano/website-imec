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

$max_length_product = 13; 

if ($_POST['update_formProductList_name'] !="") 
{

	// Inisialisasi
	$formProductList_id = $_POST['update_formProductList_id'];

	$formProductList_name = $_POST['update_formProductList_name'];

	$formProductList_status = $_POST['update_formProductList_status'];


	$query = "UPDATE product SET product_name = ?, status = ? WHERE product_id = ?";
	$params = array("sss" , $formProductList_name,$formProductList_status, $formProductList_id);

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