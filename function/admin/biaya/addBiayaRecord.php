<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['biaya_category'] !="")  
{
	// Inisialisasi
	$biaya_category = $_POST['biaya_category'];

	if($_POST['biaya_file'])
	{
		$biaya_file = $_POST['biaya_file'];
	}
	else
	{
		$biaya_file = null;
	}


	$biaya_status = $_POST['biaya_status'];

	$biaya_active_date = $_POST['biaya_active_date'];

	$biaya_expire_date = $_POST['biaya_expire_date'];


	if($biaya_active_date > $biaya_expire_date)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}
	
	$date = date('d-m-Y');
	$namaData = 'biaya';
	$namaData1 = 'biaya-cover';

	define('KB', 1024);
	define('MB', 1048576);
	define('GB', 1073741824);
	define('TB', 1099511627776);	

	/*MAIN IMAGE*/
	$newFile = true;

	$namaFile = $_FILES['biaya_image']['name'];
	$ukuranFile = $_FILES['biaya_image']['size'];
	$error = $_FILES['biaya_image']['error'];
	$tmpName = $_FILES['biaya_image']['tmp_name'];

	if($error === 4){
		echo "ERROR_FIELD_NULL";
		return false;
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

	/*COVER IMAGE*/
	$newFile1 = true;

	$namaFile1 = $_FILES['biaya_cover']['name'];
	$ukuranFile1 = $_FILES['biaya_cover']['size'];
	$error1 = $_FILES['biaya_cover']['error'];
	$tmpName1 = $_FILES['biaya_cover']['tmp_name'];

	if($error1 === 4){
		echo "ERROR_FIELD_NULL";
		return false;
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


	$nameFileBaru1 = $date;
	$nameFileBaru1 .= '-';
	$nameFileBaru1 .= $namaData1;
	$nameFileBaru1 .= '-';
	$nameFileBaru1 .= uniqid();
	$nameFileBaru1 .= '.';
	$nameFileBaru1 .= $ekstensiFile1;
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
		$biaya_user_create_date = date("Y-m-d");
		$biaya_user_update_date = date("Y-m-d");

	//get last position
		$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM biaya");
		$row = mysqli_fetch_array($result);
		$position = $row['lastPos'] + 1;


		$query = "INSERT INTO biaya (biaya_category, file_id, biaya_image, biaya_cover, status, active_date, expire_date, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
		$params = array("ssssssssssss" , $biaya_category, $biaya_file, $nameFileBaru, $nameFileBaru1, $biaya_status,$biaya_active_date,$biaya_expire_date,$position,$user_create,$biaya_user_create_date,$user_update,$biaya_user_update_date);
		$result = queryExecute($query,$params);


	// mysqli_query($dbconn, $query);

		if($result!=0)
		{
			/*IF NEW FILE UPLOADED*/
			if($newFile)
			{
				/*FILE UPLOAD SUCCESS*/
				if(move_uploaded_file($tmpName, '../../../img/pricing/' . $nameFileBaru))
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
				if(move_uploaded_file($tmpName1, '../../../img/pricing/' . $nameFileBaru1))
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

			/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Sertifikasi : Biaya';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
			echo "success";
		}
	}
	else
	{
		echo "ERROR_FIELD_NULL";
	}
	?>