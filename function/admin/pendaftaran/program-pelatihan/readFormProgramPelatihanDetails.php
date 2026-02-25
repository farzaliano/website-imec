<?php 

session_start();
include('../../../query.php');
include('../../../dbc.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../i-mec-org/signout-page.php");
	exit;
}

// check request
if(isset($_POST['id']) && isset($_POST['id']) != "")
{
	$id = $_POST['id'];	

	$query = "SELECT form_pelatihan_id, side_menu_name, form_pelatihan_category, layanan, genre, instrument, grade, nama_layanan, genre_name, instrument_name, exam_name, nama, email, no_telp, tanggal_registrasi, payment_status from form_pelatihan f LEFT JOIN side_menu m ON(f.form_pelatihan_category = m.side_menu_id) LEFT JOIN layanan_tambahan l ON(f.layanan = l.layanan_id) LEFT JOIN genre g ON(f.genre = g.genre_id) LEFT JOIN instrument i ON(f.instrument = i.instrument_id) LEFT JOIN exam e ON(f.grade = e.exam_id) WHERE form_pelatihan_id = ?";
	$params = array("s" , $id);
	if($row = queryRead($query,$params)) {
		$response = $row;
	}
	else
	{
		$response['status'] = 200;
		$response['message'] = "Data not found!";
	}

	// displaying JSON data
	echo json_encode($response);
}
else
{
	$response['status'] = 200;
	$response['message'] = "Invalid Request!";
}

?>