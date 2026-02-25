<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

$buku_ujian_category = '38';
$buku_suplemen_ujian_category = '39';
$buku_lainnya_category = '40';
$video_category = '48';

// echo $_POST['belanjaOnline_category'];

if ($_POST['belanjaOnline_name'] !="" && $_POST['belanjaOnline_price'] !="" && $_POST['belanjaOnline_info'] !="") 
{

	$belanjaOnline_genre = null;
	$belanjaOnline_instrument = null;
	$belanjaOnline_instrument_2 = null;
	$belanjaOnline_category_2 = null;


	if($_POST['belanjaOnline_category'] == $buku_ujian_category)
	{
		if ($_POST['belanjaOnline_genre'] == "" || $_POST['belanjaOnline_instrument'] == "") 
		{
			echo "ERROR_FIELD_NULL";
			return false;
		}

		$belanjaOnline_genre = $_POST['belanjaOnline_genre'];
		$belanjaOnline_instrument = $_POST['belanjaOnline_instrument'];

	}

	if($_POST['belanjaOnline_category'] == $buku_suplemen_ujian_category)
	{
		if ($_POST['belanjaOnline_genre'] == "") 
		{
			echo "ERROR_FIELD_NULL";
			return false;
		}

		$belanjaOnline_genre = $_POST['belanjaOnline_genre'];
	}

	if($_POST['belanjaOnline_category'] == $buku_lainnya_category)
	{
		if ($_POST['belanjaOnline_instrument_2'] == "") 
		{
			echo "ERROR_FIELD_NULL";
			return false;
		}

		$belanjaOnline_instrument_2 = $_POST['belanjaOnline_instrument_2'];
	}

	if($_POST['belanjaOnline_category'] == $video_category)
	{
		if ($_POST['belanjaOnline_category_2'] == "") 
		{
			echo "ERROR_FIELD_NULL";
			return false;
		}

		$belanjaOnline_category_2 = $_POST['belanjaOnline_category_2'];
	}

	// Inisialisasi
	$belanjaOnline_category = $_POST['belanjaOnline_category'];

	$belanjaOnline_name = $_POST['belanjaOnline_name'];

	$belanjaOnline_price = $_POST['belanjaOnline_price'];

	$belanjaOnline_info = $_POST['belanjaOnline_info'];

	$belanjaOnline_status = $_POST['belanjaOnline_status'];

	$belanjaOnline_discount = $_POST['belanjaOnline_discount'];

	$belanjaOnline_active_date = $_POST['belanjaOnline_active_date'];

	$belanjaOnline_expire_date = $_POST['belanjaOnline_expire_date'];

	// $belanjaOnline_image = $_POST['belanjaOnline_image'];

	$date = date('d-m-Y');

	define('KB', 1024);
	define('MB', 1048576);


	/*MAIN IMAGE*/
	$newFile = true;

	$namaFile = $_FILES['belanjaOnline_image']['name'];
	$ukuranFile = $_FILES['belanjaOnline_image']['size'];
	$error = $_FILES['belanjaOnline_image']['error'];
	$tmpName = $_FILES['belanjaOnline_image']['tmp_name'];

	if($error === 4){
		echo "ERROR_IMAGE_NULL";
		return false;
	}
	else if($ukuranFile > 500*KB){
		echo "ERROR_IMAGE_SIZE";
		return false;
	}
	else
	{

		$explodeNama = explode('.', $namaFile);

		$ekstensiFile = strtolower(end($explodeNama));

	// if($ukuranFile > 1000000){
	// 	echo "big_size";
	// 	return false;
	// }

		$namaData = 'belanja-online';
		$nameFileBaru = $date;
		$nameFileBaru .= '-';
		$nameFileBaru .= $namaData;
		$nameFileBaru .= '-';
		$nameFileBaru .= uniqid();
		$nameFileBaru .= '.';
		$nameFileBaru .= $ekstensiFile;

	}

	/*THUMBNAIL 1*/
	$newFile1 = true;

	$namaFile1 = $_FILES['belanjaOnline_image_thumbnail1']['name'];
	$ukuranFile1 = $_FILES['belanjaOnline_image_thumbnail1']['size'];
	$error1 = $_FILES['belanjaOnline_image_thumbnail1']['error'];
	$tmpName1 = $_FILES['belanjaOnline_image_thumbnail1']['tmp_name'];

	if($error1 === 4){
		$nameFileBaru1 = null;
		$newFile1 = false;
	}
	else if($ukuranFile1 > 500*KB){
		echo "ERROR_IMAGE_SIZE";
		return false;
	}
	else
	{

		$explodeNama1 = explode('.', $namaFile1);

		$ekstensiFile1 = strtolower(end($explodeNama1));

	// if($ukuranFile > 1000000){
	// 	echo "big_size";
	// 	return false;
	// }

		$namaData1 = 'belanja-online-thumbnai1';
		$nameFileBaru1 = $date;
		$nameFileBaru1 .= '-';
		$nameFileBaru1 .= $namaData1;
		$nameFileBaru1 .= '-';
		$nameFileBaru1 .= uniqid();
		$nameFileBaru1 .= '.';
		$nameFileBaru1 .= $ekstensiFile1;	
	}

	/*THUMBNAIL 2*/
	$newFile2 = true;

	$namaFile2 = $_FILES['belanjaOnline_image_thumbnail2']['name'];
	$ukuranFile2 = $_FILES['belanjaOnline_image_thumbnail2']['size'];
	$error2 = $_FILES['belanjaOnline_image_thumbnail2']['error'];
	$tmpName2 = $_FILES['belanjaOnline_image_thumbnail2']['tmp_name'];

	if($error2 === 4){
		$nameFileBaru2 = null;
		$newFile2 = false;
	}
	else if($ukuranFile2 > 500*KB){
		echo "ERROR_IMAGE_SIZE";
		return false;
	}
	else
	{

		$explodeNama2 = explode('.', $namaFile2);

		$ekstensiFile2 = strtolower(end($explodeNama2));

	// if($ukuranFile > 1000000){
	// 	echo "big_size";
	// 	return false;
	// }

		$namaData2 = 'belanja-online-thumbnail2';
		$nameFileBaru2 = $date;
		$nameFileBaru2 .= '-';
		$nameFileBaru2 .= $namaData2;
		$nameFileBaru2 .= '-';
		$nameFileBaru2 .= uniqid();
		$nameFileBaru2 .= '.';
		$nameFileBaru2 .= $ekstensiFile2;		
	}

	/*THUMBNAIL 3*/
	$newFile3 = true;

	$namaFile3 = $_FILES['belanjaOnline_image_thumbnail3']['name'];
	$ukuranFile3 = $_FILES['belanjaOnline_image_thumbnail3']['size'];
	$error3 = $_FILES['belanjaOnline_image_thumbnail3']['error'];
	$tmpName3 = $_FILES['belanjaOnline_image_thumbnail3']['tmp_name'];

	if($error3 === 4){
		$nameFileBaru3 = null;
		$newFile3 = false;
	}
	else if($ukuranFile3 > 500*KB){
		echo "ERROR_IMAGE_SIZE";
		return false;
	}
	else
	{

		$explodeNama3 = explode('.', $namaFile3);

		$ekstensiFile3 = strtolower(end($explodeNama3));

	// if($ukuranFile > 1000000){
	// 	echo "big_size";
	// 	return false;
	// }

		$namaData3 = 'belanja-online-thumbnail3';
		$nameFileBaru3 = $date;
		$nameFileBaru3 .= '-';
		$nameFileBaru3 .= $namaData3;
		$nameFileBaru3 .= '-';
		$nameFileBaru3 .= uniqid();
		$nameFileBaru3 .= '.';
		$nameFileBaru3 .= $ekstensiFile3;	
	}

	//set variabel values.
	$id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);

	$user_create = $row['username'];
	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_create_date = date("Y-m-d");
	$user_update_date = date("Y-m-d");

	//get last position
	$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM item WHERE item_category = '$belanjaOnline_category'");
	$row = mysqli_fetch_array($result);
	$position = $row['lastPos'] + 1;

	if ($belanjaOnline_discount > 100) {
		$belanjaOnline_discount = 100;
	}

	$query = "INSERT INTO item(item_name, item_discount, genre_id, instrument_id, instrument_belanja_online_id, category_belanja_online_id, item_info, item_price, item_category, item_image, item_image_thumbnail1, item_image_thumbnail2, item_image_thumbnail3, status, active_date, expire_date, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ? ,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
	
	$params = array("sssssssssssssssssssss", $belanjaOnline_name, $belanjaOnline_discount, $belanjaOnline_genre, $belanjaOnline_instrument, $belanjaOnline_instrument_2, $belanjaOnline_category_2, $belanjaOnline_info, $belanjaOnline_price, $belanjaOnline_category, $nameFileBaru, $nameFileBaru1, $nameFileBaru2, $nameFileBaru3, $belanjaOnline_status, $belanjaOnline_active_date, $belanjaOnline_expire_date, $position, $user_create, $user_create_date, $user_update, $user_update_date);

	$successStatus = true;
	
	if(queryExecute($query,$params)){

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/belanja-online/' . $nameFileBaru))
			{

				$successStatus = true;

			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 1";
				return false;

			}
		}

		/*IF THUMBNAIL 1 UPLOADED*/
		if($newFile1)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName1, '../../../img/belanja-online/' . $nameFileBaru1))
			{

				$successStatus = true;

			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 1";
				return false;

			}
		}

		/*IF THUMBNAIL 2 UPLOADED*/
		if($newFile2)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName2, '../../../img/belanja-online/' . $nameFileBaru2))
			{

				$successStatus = true;

			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 2";
				return false;

			}
		}

		/*IF THUMBNAIL 3 UPLOADED*/
		if($newFile3)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName3, '../../../img/belanja-online/' . $nameFileBaru3))
			{

				$successStatus = true;

			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 3";
				return false;

			}
		}

		/*IF NO NEW FILE*/
			// else
			// {
			// 	echo "success";
			// }
		if($successStatus)
		{
			/*UPDATE AUDIT TRAIL DATA*/
			$audit_trail_action = 'ADD';
			$audit_trail_data_name = 'Belanja Online';
			$audit_trail_status = '1';
			$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
			$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
			queryExecute($query_audit,$params);
			echo "success";
		}

	}
	else
	{
		echo "error 1";
		// exit();
	}

	// echo "success";
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>