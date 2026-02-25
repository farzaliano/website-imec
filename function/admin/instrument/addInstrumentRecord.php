<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['instrument_name'] !="") 
{
	// Inisialisasi
	$genre_id = $_POST['instrument_genre'];

	$instrument_name = $_POST['instrument_name'];

	$instrument_info = $_POST['instrument_info'];

	$instrument_status = $_POST['instrument_status'];

	$date = date('d-m-Y');
	$namaData = 'instrumen';

	define('KB', 1024);
	define('MB', 1048576);
	
	$newFile = true;

	$namaFile = $_FILES['instrument_image']['name'];
	$ukuranFile = $_FILES['instrument_image']['size'];
	$error = $_FILES['instrument_image']['error'];
	$tmpName = $_FILES['instrument_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = null;
		$newFile = false;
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

		$nameFileBaru = $date;
		$nameFileBaru .= '-';
		$nameFileBaru .= $namaData;
		$nameFileBaru .= '-';
		$nameFileBaru .= uniqid();
		$nameFileBaru .= '.';
		$nameFileBaru .= $ekstensiFile;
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
	$instrument_user_create_date = date("Y-m-d");
	$instrument_user_update_date = date("Y-m-d");
	$user_name = $row['full_name'];

	//get last position
	$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM instrument");
	$row = mysqli_fetch_array($result);
	$position = $row['lastPos'] + 1;


	$query = "INSERT INTO instrument (genre_id,instrument_name, instrument_image, instrument_info, status, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
	$params = array("ssssssssss" , $genre_id, $instrument_name, $nameFileBaru, $instrument_info, $instrument_status,$position,$user_create,$instrument_user_create_date,$user_update,$instrument_user_update_date);
	$result = queryExecute($query,$params);


	// mysqli_query($dbconn, $query);

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Tipe Sertifikasi : Instrumen';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/instrument/' . $nameFileBaru))
			{

				echo "success";

			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed";
				return false;

			}
		}
		/*IF NO NEW FILE*/
		else
		{
			echo "success";
		}

		// echo "success";
	}
	else
	{
		// unlink("../../../img/instrument/" . $instrument_image);
	}
}
else
{
	// unlink("../../../img/instrument/" . $_POST['instrument_image']);
	echo "ERROR_FIELD_NULL";
}
?>