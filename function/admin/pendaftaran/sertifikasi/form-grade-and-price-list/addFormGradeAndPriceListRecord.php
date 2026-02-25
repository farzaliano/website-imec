<?php 

session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

$max_length_price = 13; 

if ($_POST['formGradeAndPriceList_grade'] !="" && $_POST['formGradeAndPriceList_price'] !="") {

	// Inisialisasi
	$formGradeAndPriceList_genre = $_POST['formGradeAndPriceList_genre'];

	$formGradeAndPriceList_form = $_POST['formGradeAndPriceList_form'];

	$formGradeAndPriceList_grade = $_POST['formGradeAndPriceList_grade'];

	$formGradeAndPriceList_price = $_POST['formGradeAndPriceList_price'];
	
	$formGradeAndPriceList_price_digital = null;
	
	if(isset($_POST['formGradeAndPriceList_price_digital']))
	{
		if($_POST['formGradeAndPriceList_price_digital'] != "")
		{
			$formGradeAndPriceList_price_digital = $_POST['formGradeAndPriceList_price_digital'];
		}
		else
		{
		    if($formGradeAndPriceList_form != 'TGE')
		    {
		        echo "ERROR_FIELD_NULL";
			    return false;
		    }
		}
	}
	
	$formGradeAndPriceList_category = null;

	if(isset($_POST['formGradeAndPriceList_category']))
	{
		if($_POST['formGradeAndPriceList_category'] != "")
		{
			$formGradeAndPriceList_category = $_POST['formGradeAndPriceList_category'];
		}
		else
		{
			echo "ERROR_FIELD_NULL";
			return false;
		}
	}
	

	

	if((strlen($formGradeAndPriceList_price) > $max_length_price) && (strlen($formGradeAndPriceList_price_digital) > $max_length_price))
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


	$query = "INSERT INTO grade_and_price(kode_genre, kode_form, grade, price, price_digital, kategori) VALUES (?, ?, ?, ?, ?, ?);";
	
	$params = array("ssssss", $formGradeAndPriceList_genre, $formGradeAndPriceList_form, $formGradeAndPriceList_grade, $formGradeAndPriceList_price, $formGradeAndPriceList_price_digital,  $formGradeAndPriceList_category);

	$successStatus = true;
	
	if(queryExecute($query,$params))
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$id = $_SESSION['id'];
		$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);
		$user_name = $row['full_name'];
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Daftar Grade dan Harga';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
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