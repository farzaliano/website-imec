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

if ($_POST['update_formGradeAndPriceList_grade'] !="" && $_POST['update_formGradeAndPriceList_price'] !="") 
{

	// Inisialisasi
	$update_formGradeAndPriceList_id = $_POST['update_formGradeAndPriceList_id'];
	
	$update_formGradeAndPriceList_form = $_POST['update_formGradeAndPriceList_form'];

	$update_formGradeAndPriceList_grade = $_POST['update_formGradeAndPriceList_grade'];

	$update_formGradeAndPriceList_price = $_POST['update_formGradeAndPriceList_price'];

	$update_formGradeAndPriceList_price_digital = null;
	
	if(isset($_POST['update_formGradeAndPriceList_price_digital']))
	{
		if($_POST['update_formGradeAndPriceList_price_digital'] != "")
		{
			$update_formGradeAndPriceList_price_digital = $_POST['update_formGradeAndPriceList_price_digital'];
		}
		else
		{
		    if($update_formGradeAndPriceList_form != 'TGE')
		    {
		        echo "ERROR_FIELD_NULL";
			    return false;
		    }
		}
	}


	if((strlen($update_formGradeAndPriceList_price) > $max_length_price && strlen($update_formGradeAndPriceList_price_digital) > $max_length_price))
	{
		echo "ERROR_VALUE_LENGTH";
		return false;
	}

	//set variabel values.
	// $id = $_SESSION['id'];
	// //ambil username berdasarkan id
	// $query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	// $params = array("i" , $id);
	// $row = queryRead($query,$params);
	

	// $user_update = $row['username'];
	// $user_update_date = date("Y-m-d");


	$query = "UPDATE grade_and_price SET grade = ?, price = ?, price_digital = ? WHERE grade_and_price_id = ?";
	$params = array("ssss" , $update_formGradeAndPriceList_grade,$update_formGradeAndPriceList_price,$update_formGradeAndPriceList_price_digital, $update_formGradeAndPriceList_id);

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
		$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Daftar Grade dan Harga';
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


}
else
{
	echo "ERROR_FIELD_NULL";
}

?>